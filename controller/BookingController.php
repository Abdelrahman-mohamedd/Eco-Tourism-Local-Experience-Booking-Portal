<?php
require_once __DIR__ . '/../models/BaseModel.php';
require_once __DIR__ . '/../models/Booking.php';




interface Discount {
    public function getDiscountPercentage();
}

class LargeGroupDiscount implements Discount {
    public function getDiscountPercentage() { return 0.25; }
}

class MediumGroupDiscount implements Discount {
    public function getDiscountPercentage() { return 0.15; }
}

class SmallGroupDiscount implements Discount {
    public function getDiscountPercentage() { return 0.10; }
}

class NoDiscount implements Discount {
    public function getDiscountPercentage() { return 0.00; }
}




interface Refund {
    public function calculateRefund($paidAmount);
}

class FullRefund implements Refund {
    public function calculateRefund($paidAmount) {
        return ['refund_pct' => 100, 'refund_amount' => $paidAmount, 'penalty' => 0];
    }
}

class HalfRefund implements Refund {
    public function calculateRefund($paidAmount) {
        return ['refund_pct' => 50, 'refund_amount' => $paidAmount * 0.5, 'penalty' => $paidAmount * 0.5];
    }
}

class NoRefund implements Refund {
    public function calculateRefund($paidAmount) {
        return ['refund_pct' => 0, 'refund_amount' => 0, 'penalty' => $paidAmount];
    }
}



interface BookingObserver {
    public function update($experienceId);
}

interface BookingSubject {
    public function attach(BookingObserver $observer);
    public function notify($experienceId);
}

class CancellationNotifier implements BookingSubject {
    private $observers = [];
    public function attach(BookingObserver $observer) {
        $this->observers[] = $observer;
    }
    public function notify($experienceId) {
        foreach ($this->observers as $observer) {
            $observer->update($experienceId);
        }
    }
}

class WaitlistPromoter implements BookingObserver {
    private $controller;
    public function __construct($controller) {
        $this->controller = $controller;
    }
    public function update($experienceId) {
        $this->controller->promoteFromWaitlist($experienceId);
    }
}


class BookingController {

    public function calculateFinalPrice($basePrice, $groupSize) {

        $discount = new NoDiscount();

        if ($groupSize >= 10) {
            $discount = new LargeGroupDiscount();      
        } elseif ($groupSize >= 7) {
            $discount = new MediumGroupDiscount();      
        } elseif ($groupSize >= 5) {
            $discount = new SmallGroupDiscount();    
        }

        $discount = $discount->getDiscountPercentage();

        $pricePerPerson  = $basePrice * (1 - $discount);
        $totalPrice      = $pricePerPerson * $groupSize;
        $discountAmount  = ($basePrice * $groupSize) - $totalPrice;

        return [
            'base_price'      => $basePrice,
            'group_size'      => $groupSize,
            'discount_pct'    => $discount * 100,
            'discount_amount' => round($discountAmount, 2),
            'price_per_person'=> round($pricePerPerson, 2),
            'total_price'     => round($totalPrice, 2),
        ];
    }


    public function calculateCancellationRefund($bookingId) {
        $bookingModel = new Booking();
        $booking = $bookingModel->getById($bookingId);

        if (!$booking) {
            return ['error' => 'Booking not found'];
        }

        $db = DBController::getInstance()->getConnection();
        $expId  = $db->real_escape_string($booking['experience_id']);
        $result = $db->query("SELECT start_date FROM experiences WHERE id = $expId");
        $exp    = $result ? $result->fetch_assoc() : null;

        $paidAmount = (float)$booking['final_price'];

        if (!$exp || !$exp['start_date']) {
            $refund = new FullRefund();
            $refundData = $refund->calculateRefund($paidAmount);
            
            return [
                'booking_id'    => $bookingId,
                'paid_amount'   => $paidAmount,
                'hours_left'    => 999,
                'refund_pct'    => $refundData['refund_pct'],
                'refund_amount' => round($refundData['refund_amount'], 2),
                'penalty'       => $refundData['penalty'],
            ];
        }

        $now        = new DateTime();
        $tourDate   = new DateTime($exp['start_date']);
        $hoursLeft  = ($tourDate->getTimestamp() - $now->getTimestamp()) / 3600;

        
        if ($hoursLeft > 48) {
            $refund= new FullRefund();
        } elseif ($hoursLeft > 24) {
            $refund = new HalfRefund();
        } else {
            $refund = new NoRefund();
        }

        $refundData = $refund->calculateRefund($paidAmount);

        return [
            'booking_id'    => $bookingId,
            'paid_amount'   => $paidAmount,
            'hours_left'    => round($hoursLeft, 1),
            'refund_pct'    => $refundData['refund_pct'],
            'refund_amount' => round($refundData['refund_amount'], 2),
            'penalty'       => round($refundData['penalty'], 2),
        ];
    }

    public function cancelBooking($bookingId) {
        $refund = $this->calculateCancellationRefund($bookingId);

        if (isset($refund['error'])) {
            return $refund;
        }

        $bookingModel = new Booking();
        $db = DBController::getInstance()->getConnection();
        $booking = $bookingModel->getById($bookingId);

        $db->query("
            UPDATE experiences
            SET available_seats = available_seats + {$booking['group_size']}
            WHERE id = {$booking['experience_id']}
        ");
        $bookingModel->updateStatus($bookingId, 'cancelled');

        $booking = $bookingModel->getById($bookingId);

        // Apply Waitlist Observer Pattern
        $notifier = new CancellationNotifier();
        $notifier->attach(new WaitlistPromoter($this));
        $notifier->notify($booking['experience_id']);

        return [
            'status'        => 'cancelled',
            'refund_amount' => $refund['refund_amount'],
            'message'       => "Booking cancelled successfully! Refund: $" .
                                $refund['refund_amount'] .
                                " ({$refund['refund_pct']}%) applied based on cancellation rules.",
        ];
    }

    public function promoteFromWaitlist($experienceId) {
        $bookingModel = new Booking();
        $next = $bookingModel->getFirstWaitlisted($experienceId);

        if (!$next) return false;   

        $db    = DBController::getInstance()->getConnection();
        $expId = $db->real_escape_string($experienceId);
        $res   = $db->query("SELECT available_seats FROM experiences WHERE id = $expId");
        $exp   = $res ? $res->fetch_assoc() : null;

        if (!$exp || $exp['available_seats'] < 1) return false;

        $bookingModel->updateStatus($next['id'], 'confirmed');

        $db->query("UPDATE experiences SET available_seats = available_seats - {$next['group_size']}
                    WHERE id = $expId");

        return [
            'promoted_booking_id' => $next['id'],
            'user_id'             => $next['user_id'],
            'message'             => 'Waitlisted booking promoted to confirmed.',
        ];
    }

    public function processBooking($userId, $experienceId, $groupSize) {
        $db    = DBController::getInstance()->getConnection();
        $expId = $db->real_escape_string($experienceId);

        $res = $db->query("SELECT * FROM experiences WHERE id = $expId AND is_active = 1");
        if (!$res || $res->num_rows == 0) {
            return ['status' => 'error', 'message' => 'Experience not found.'];
        }
        $experience = $res->fetch_assoc();

        $pricing = $this->calculateFinalPrice($experience['price'], $groupSize);

        if ($experience['available_seats'] < $groupSize) {
            $userId_e    = $db->real_escape_string($userId);
            $groupSize_e = $db->real_escape_string($groupSize);
            $total       = $db->real_escape_string($pricing['total_price']);

            $db->query("INSERT INTO bookings
                        (user_id, experience_id, group_size, total_price, final_price, status)
                        VALUES ($userId_e, $expId, $groupSize_e, $total, $total, 'waitlisted')");

            return [
                'status'  => 'waitlisted',
                'message' => 'Tour is full. You have been added to the waitlist.',
            ];
        }

        $userId_e     = $db->real_escape_string($userId);
        $groupSize_e  = $db->real_escape_string($groupSize);
        $total        = $db->real_escape_string($pricing['total_price']);
        $discount     = $db->real_escape_string($pricing['discount_amount']);
        $final        = $db->real_escape_string($pricing['total_price']);

        $db->query("INSERT INTO bookings
                    (user_id, experience_id, group_size, total_price, discount_amount, final_price, status)
                    VALUES ($userId_e, $expId, $groupSize_e, $total, $discount, $final, 'confirmed')");

        $bookingId = $db->insert_id;

        $db->query("UPDATE experiences
                    SET available_seats = available_seats - $groupSize_e
                    WHERE id = $expId");

        $db->query("INSERT INTO payments
                    (booking_id, amount, payment_method, status, is_escrow)
                    VALUES ($bookingId, $final, 'credit_card', 'pending', 1)");

        return [
            'status'     => 'confirmed',
            'booking_id' => $bookingId,
            'pricing'    => $pricing,
            'message'    => 'Booking confirmed! Payment is held in escrow until tour completion.',
        ];
    }

    public function releaseEscrow($bookingId) {
        $bookingModel = new Booking();
        $booking = $bookingModel->getById($bookingId);

        if (!$booking || $booking['status'] !== 'pending') {
            return ['error' => 'Booking not found or not in escrow.'];
        }

        $db = DBController::getInstance()->getConnection();
        $id = $db->real_escape_string($bookingId);

        $bookingModel->updateStatus($bookingId, 'confirmed');

        $db->query("UPDATE payments SET status = 'completed' WHERE booking_id = $id");

        return [
            'status'  => 'released',
            'message' => 'Escrow released. Payment transferred to guide.',
        ];
    }
}
?>
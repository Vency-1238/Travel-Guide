<?php
namespace Controllers;

use Core\Request;
use Core\Response;
use Core\AuthMiddleware;
use Models\Booking;
use Models\Package;

class BookingController {
    
    public function create(Request $request) {
        $auth = AuthMiddleware::authenticate($request);
        
        $packageId = $request->getBodyParam('package_id');
        $travelDate = $request->getBodyParam('travel_date');
        $numTravelers = $request->getBodyParam('num_travelers');
        
        // Validation
        $errors = [];
        
        if (empty($packageId)) {
            $errors['package_id'] = 'Package is required';
        }
        
        if (empty($travelDate)) {
            $errors['travel_date'] = 'Travel date is required';
        }
        
        if (empty($numTravelers) || $numTravelers < 1) {
            $errors['num_travelers'] = 'Number of travelers must be at least 1';
        }
        
        if (!empty($errors)) {
            Response::validationError($errors);
        }
        
        // Get package details
        $packageModel = new Package();
        $package = $packageModel->getById($packageId);
        
        if (!$package) {
            Response::notFound('Package not found');
        }
        
        // Calculate total cost
        $totalCost = $package['price'] * $numTravelers;
        
        $bookingModel = new Booking();
        $bookingId = $bookingModel->create([
            'user_id' => $auth['user_id'],
            'package_id' => $packageId,
            'travel_date' => $travelDate,
            'num_travelers' => $numTravelers,
            'total_cost' => $totalCost,
            'status' => 'Pending'
        ]);
        
        if ($bookingId) {
            $booking = $bookingModel->getById($bookingId);
            Response::success($booking, 'Booking created successfully', 201);
        } else {
            Response::serverError('Failed to create booking');
        }
    }
    
    public function myBookings(Request $request) {
        $auth = AuthMiddleware::authenticate($request);
        
        $bookingModel = new Booking();
        $bookings = $bookingModel->getByUserId($auth['user_id']);
        
        Response::success($bookings);
    }
    
    public function show(Request $request, $params) {
        $auth = AuthMiddleware::authenticate($request);
        $id = $params['id'] ?? null;
        
        if (!$id) {
            Response::error('Booking ID is required', 400);
        }
        
        $bookingModel = new Booking();
        $booking = $bookingModel->getById($id);
        
        if (!$booking) {
            Response::notFound('Booking not found');
        }
        
        // Ensure user can only view their own bookings
        if ($auth['role'] !== 'admin' && $booking['user_id'] != $auth['user_id']) {
            Response::forbidden('Access denied');
        }
        
        Response::success($booking);
    }
}

<?php
namespace Controllers;

use Core\Request;
use Core\Response;
use Core\AuthMiddleware;
use Models\Package;
use Models\Booking;
use Models\User;

class AdminController {
    
    public function stats(Request $request) {
        AuthMiddleware::requireAdmin($request);
        
        $packageModel = new Package();
        $bookingModel = new Booking();
        $userModel = new User();
        
        $stats = [
            'total_users' => $userModel->getTotalCount(),
            'total_packages' => $packageModel->getTotalCount(),
            'total_bookings' => $bookingModel->getTotalCount(),
            'total_revenue' => $bookingModel->getTotalRevenue()
        ];
        
        Response::success($stats);
    }
    
    // Package Management
    public function createPackage(Request $request) {
        AuthMiddleware::requireAdmin($request);
        
        $title = $request->getBodyParam('title');
        $destination = $request->getBodyParam('destination');
        $description = $request->getBodyParam('description');
        $price = $request->getBodyParam('price');
        $durationDays = $request->getBodyParam('duration_days');
        $mainImageUrl = $request->getBodyParam('main_image_url') ?? 'default-package.jpg';
        $isFeatured = $request->getBodyParam('is_featured') ?? 0;
        
        // Validation
        $errors = [];
        
        if (empty($title)) {
            $errors['title'] = 'Title is required';
        }
        
        if (empty($destination)) {
            $errors['destination'] = 'Destination is required';
        }
        
        if (empty($price) || $price <= 0) {
            $errors['price'] = 'Valid price is required';
        }
        
        if (empty($durationDays) || $durationDays <= 0) {
            $errors['duration_days'] = 'Valid duration is required';
        }
        
        if (!empty($errors)) {
            Response::validationError($errors);
        }
        
        $packageModel = new Package();
        $packageId = $packageModel->create([
            'title' => $title,
            'destination' => $destination,
            'description' => $description,
            'price' => $price,
            'duration_days' => $durationDays,
            'main_image_url' => $mainImageUrl,
            'is_featured' => $isFeatured
        ]);
        
        if ($packageId) {
            $package = $packageModel->getById($packageId);
            Response::success($package, 'Package created successfully', 201);
        } else {
            Response::serverError('Failed to create package');
        }
    }
    
    public function updatePackage(Request $request, $params) {
        AuthMiddleware::requireAdmin($request);
        
        $id = $params['id'] ?? null;
        
        if (!$id) {
            Response::error('Package ID is required', 400);
        }
        
        $packageModel = new Package();
        $existingPackage = $packageModel->getById($id);
        
        if (!$existingPackage) {
            Response::notFound('Package not found');
        }
        
        $title = $request->getBodyParam('title');
        $destination = $request->getBodyParam('destination');
        $description = $request->getBodyParam('description');
        $price = $request->getBodyParam('price');
        $durationDays = $request->getBodyParam('duration_days');
        $mainImageUrl = $request->getBodyParam('main_image_url') ?? $existingPackage['main_image_url'];
        $isFeatured = $request->getBodyParam('is_featured') ?? 0;
        
        $success = $packageModel->update($id, [
            'title' => $title,
            'destination' => $destination,
            'description' => $description,
            'price' => $price,
            'duration_days' => $durationDays,
            'main_image_url' => $mainImageUrl,
            'is_featured' => $isFeatured
        ]);
        
        if ($success) {
            $package = $packageModel->getById($id);
            Response::success($package, 'Package updated successfully');
        } else {
            Response::serverError('Failed to update package');
        }
    }
    
    public function deletePackage(Request $request, $params) {
        AuthMiddleware::requireAdmin($request);
        
        $id = $params['id'] ?? null;
        
        if (!$id) {
            Response::error('Package ID is required', 400);
        }
        
        $packageModel = new Package();
        $package = $packageModel->getById($id);
        
        if (!$package) {
            Response::notFound('Package not found');
        }
        
        $success = $packageModel->delete($id);
        
        if ($success) {
            Response::success(null, 'Package deleted successfully');
        } else {
            Response::serverError('Failed to delete package');
        }
    }
    
    // Booking Management
    public function getAllBookings(Request $request) {
        AuthMiddleware::requireAdmin($request);
        
        $status = $request->getParam('status');
        $bookingModel = new Booking();
        $bookings = $bookingModel->getAll($status);
        
        Response::success($bookings);
    }
    
    public function updateBookingStatus(Request $request, $params) {
        AuthMiddleware::requireAdmin($request);
        
        $id = $params['id'] ?? null;
        $status = $request->getBodyParam('status');
        
        if (!$id) {
            Response::error('Booking ID is required', 400);
        }
        
        if (!in_array($status, ['Pending', 'Confirmed', 'Canceled'])) {
            Response::error('Invalid status', 400);
        }
        
        $bookingModel = new Booking();
        $booking = $bookingModel->getById($id);
        
        if (!$booking) {
            Response::notFound('Booking not found');
        }
        
        $success = $bookingModel->updateStatus($id, $status);
        
        if ($success) {
            $updatedBooking = $bookingModel->getById($id);
            Response::success($updatedBooking, 'Booking status updated successfully');
        } else {
            Response::serverError('Failed to update booking status');
        }
    }
}

<?php

use App\Http\Controllers\AppointmentAvailabilityController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\CustomizationController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\HelpCenterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoicesController;
use App\Http\Controllers\ManageFAQsController;
use App\Http\Controllers\MeasurementController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\TryOnController;
use App\Http\Controllers\UserAccountManagementController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages\home\home');
});

Route::get('/dashboard', [HomeController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::put('/profile', [ProfileController::class, 'updatePhoto'])->name('profile.update_photo');
});

require __DIR__.'/auth.php';


Route::get('/admin', [HomeController::class, 'admindash'])->name('admin.dashboard');
Route::get('/customer', [HomeController::class, 'customerdash'])->name('customer.dashboard');
Route::get('/tailor', [HomeController::class, 'tailordash'])->name('tailor.dashboard');

Route::get('/admin/UserAccountManagement', [UserAccountManagementController::class, 'UserAccountManagement'])->name('admin.UserAccountManagement');
Route::get('/admin/users/{id}', [UserAccountManagementController::class, 'destroy'])->name('users.destroy');
Route::post('/admin/users/store', [UserAccountManagementController::class, 'store'])->name('users.store');
Route::put('/admin/users/update/{id}', [UserAccountManagementController::class, 'update'])->name('users.update');

Route::get('/users/HelpCenter', [HelpCenterController::class, 'HelpCenter'])->name('users.HelpCenter');
Route::post('/users/store', [HelpCenterController::class, 'store'])->name('users.storeRequest');

Route::get('/admin/HelpCenter', [HelpCenterController::class, 'adminHelpCenter'])->name('admin.HelpCenter');
Route::put('/admin/HelpCenter/update/{id}', [HelpCenterController::class, 'update'])->name('HelpCenter.update');

Route::get('/admin/ManageFAQs', [ManageFAQsController::class, 'ManageFAQs'])->name('admin.ManageFAQs');
Route::get('/users/FAQs', [ManageFAQsController::class, 'FAQs'])->name('users.FAQs');
Route::post('/admin/ManageFAQs/store', [ManageFAQsController::class, 'store'])->name('ManageFAQs.store');
Route::put('/admin/ManageFAQs/update/{id}', [ManageFAQsController::class, 'update'])->name('ManageFAQs.update');
Route::get('/admin/ManageFAQs/destroy{id}', [ManageFAQsController::class, 'destroy'])->name('ManageFAQs.destroy');


Route::get('/users/profile', [ProfileController::class, 'profile'])->name('users.profile');

Route::get('/chat/{receiverId}', [MessageController::class, 'index'])->name('chat.index');
Route::post('/chat', [MessageController::class, 'store'])->name('chat.store');

Route::get('/HireTailor', [HomeController::class, 'HireTailor'])->name('customer.HireTailor');

Route::get('/ShowProfile/{id}', [ProfileController::class, 'ShowProfile'])->name('users.ShowProfile');


Route::get('/Tailor/AddPortfolio', [PortfolioController::class, 'AddPortfolio'])->name('Tailor.AddPortfolio');
Route::post('/Portfolio/store', [PortfolioController::class, 'store'])->name('Portfolio.store');
Route::get('/Portfolio/destroy/{id}', [PortfolioController::class, 'destroy'])->name('Portfolio.destroy');

Route::get('/users/MeasurementProfile', [MeasurementController::class, 'MeasurementProfile'])->name('users.MeasurementProfile');


Route::get('/Tailor/AppointmentAvailability', [AppointmentAvailabilityController::class, 'AppointmentAvailability'])->name('Tailor.AppointmentAvailability');
Route::post('/AppointmentAvailability/store', [AppointmentAvailabilityController::class, 'store'])->name('Tailor.AppointmentAvailability.store');
Route::delete('/Appointment/destroy/{id}', [AppointmentAvailabilityController::class, 'destroy'])->name('appointments.destroy');

Route::get('/Appointment/{Id}', [AppointmentController::class, 'index'])->name('Appointment.index');
Route::post('/Appointment/store/{tailor_id}', [AppointmentController::class, 'store'])->name('Appointment.store');
Route::get('/TailorAppointment', [AppointmentController::class, 'TailorIndex'])->name('TailorAppointment.index');
Route::put('/TailorAppointment/update/{id}', [AppointmentController::class, 'update'])->name('TailorAppointment.update');
Route::get('/CustomerAppointment', [AppointmentController::class, 'CustomerIndex'])->name('CustomerAppointment.index');


Route::post('/Measurements/Store/{id}', [MeasurementController::class, 'store'])->name('measurements.store');
Route::get('/Measurements/updateIndex/{id}', [MeasurementController::class, 'updateIndex'])->name('Measurement.update.Index');
Route::post('/Measurements/update', [MeasurementController::class, 'update'])->name('Measurement.update');

Route::get('/invoices/Index/{id}', [InvoicesController::class, 'Index'])->name('invoices.Index');
Route::post('/invoices/store/{id}', [InvoicesController::class, 'store'])->name('invoices.store');
Route::get('Customer/invoices/Index/{id}', [InvoicesController::class, 'CustomerIndex'])->name('Customer.invoices.Index');
Route::get('/invoices/download/{id}', [InvoicesController::class, 'downloadInvoice'])->name('invoices.download');


Route::get('/MakeOrder/{id}', [OrderController::class, 'MakeOrder'])->name('MakeOrder');
Route::get('/Order/{id}', [OrderController::class, 'index'])->name('Order.index');
Route::get('/Order/store/{id}', [OrderController::class, 'store'])->name('Order.store');
Route::get('Customer/ViewOrder/{id}', [OrderController::class, 'ViewOrder'])->name('ViewOrder');
Route::get('/TailorOrder/{id}', [OrderController::class, 'TailorOrderIndex'])->name('TailorOrder.index');
Route::get('TailorOrder/ViewOrder/{id}', [OrderController::class, 'TailorOrderView'])->name('TailorOrderView');
Route::put('/Order/update/{id}', [OrderController::class, 'update'])->name('Order.update');
Route::get('/Delivered/update/{id}', [OrderController::class, 'Order_Delivered'])->name('Order.Delivered');

Route::get('/session/{id}', 'App\Http\Controllers\StripeController@session')->name('session');
Route::get('/success/{id}', 'App\Http\Controllers\StripeController@success')->name('success');
Route::get('/checkout', [StripeController::class, 'checkout'])->name('checkout');


Route::get('/Customization', [CustomizationController::class, 'index'])->name('Customization.index');
Route::get('/AdminCustomization', [CustomizationController::class, 'AdminIndex'])->name('AdminCustomization.index');
Route::post('/Add_Customization_Item/store', [CustomizationController::class, 'Add_Customization_Item_Store'])->name('Add_Customization_Item.store');
Route::get('/EditCustomization/{id}', [CustomizationController::class, 'EditCustomization'])->name('EditCustomization');
Route::post('/AddcustomizationCategory/store/{id}', [CustomizationController::class, 'AddcustomizationCategory'])->name('customization_Category.store');
Route::post('/Add_customization_Part/store/{id}', [CustomizationController::class, 'Add_customization_Part_store'])->name('Add_customization_Part.store');
Route::get('/showCustomization/{id}', [CustomizationController::class, 'showCustomization'])->name('showCustomization');
Route::put('/customizations/toggle-status/{id}', [CustomizationController::class, 'toggleStatus'])->name('toggleStatus');
Route::delete('/Category/destroy/{id}', [CustomizationController::class, 'DELETE_Category'])->name('DELETE_Category');
Route::delete('/item/destroy/{id}', [CustomizationController::class, 'DELETE_item'])->name('DELETE_item');

Route::post('/customizations/store/{id}', [CustomizationController::class, 'store'])->name('customizations.store');
Route::get('/Previous_customization', [CustomizationController::class, 'Previous_customization'])->name('Previous_customization.index');
Route::get('/show_Previous_Customization/{id}', [CustomizationController::class, 'showPreviousCustomization'])->name('showPreviousCustomization');
Route::delete('/PreviousCustomization/destroy/{id}', [CustomizationController::class, 'DELETEPreviousCustomization'])->name('DELETEPreviousCustomization');
Route::delete('/PreviousCustomizationItem/destroy/{id}', [CustomizationController::class, 'DELETEPreviousCustomizationItem'])->name('DELETEPreviousCustomizationItem');
Route::delete('/Delete_Admin-Customization_Items/{id}', [CustomizationController::class, 'DeleteAdminCustomizationItems'])->name('Delete_Admin-Customization_Items');

Route::get('/Customized/View/{id}', [CustomizationController::class, 'View'])->name('Customized.View');

Route::post('/feedback/submit/{id}', [FeedbackController::class, 'submitFeedback'])->name('feedback.submit');



Route::get('/Virtual_TryOn', [TryOnController::class, 'index'])->name('home');
Route::post('/remove-background', [TryOnController::class, 'remove'])->name('remove.bg');
Route::get('/TryOn', [TryOnController::class, 'TryOn'])->name('TryOn');

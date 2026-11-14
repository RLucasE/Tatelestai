<?php

use App\Enums\UserState;
use App\Http\Controllers\AdmOfferController;
use App\Http\Controllers\AdmPurchaseClaimController;
use App\Http\Controllers\AdmReportController;
use App\Http\Controllers\AdmUserController;
use App\Http\Controllers\CustomerCartController;
use App\Http\Controllers\CustomerPaymentController;
use App\Http\Controllers\CustomerPurchaseClaimController;
use App\Http\Controllers\CustomerReportController;
use App\Http\Controllers\CustomerSellController;
use App\Http\Controllers\DashboardExportController;
use App\Http\Controllers\EstablishmentReviewController;
use App\Http\Controllers\EstablishmentTypeController;
use App\Http\Controllers\EstablishmentVerificationController;
use App\Http\Controllers\FoodEstablishmentController;
use App\Http\Controllers\GooglePlacesController;
use App\Http\Controllers\MercadoPagoWebhookController;
use App\Http\Controllers\PackCustomerController;
use App\Http\Controllers\PackSellerController;
use App\Http\Controllers\PackTemplateController;
use App\Http\Controllers\PublicDataController;
use App\Http\Controllers\PurchaseClaimEvidenceController;
use App\Http\Controllers\SellController;
use App\Http\Controllers\SellerDashboardController;
use App\Http\Controllers\SellerSellController;
use App\Http\Controllers\UserManagement;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'role:default'])->post('/select-role', [UserManagement::class, 'chooseRole']);

Route::middleware(['auth:sanctum', 'role:customer'])->group(function () {
    Route::middleware(['user.state:'.UserState::ACTIVE->value])->group(function () {
        Route::get('/packs', [PackCustomerController::class, 'index']);
        Route::get('/packs/{id}', [PackCustomerController::class, 'show']);
        Route::get('/establishments/{id}', [FoodEstablishmentController::class, 'show']);
        Route::get('/customer-cart', [CustomerCartController::class, 'customerCart']);
        Route::post('/add-to-cart', [CustomerCartController::class, 'addToCart']);
        Route::prefix('customer/pack-reservations')->group(function () {
            Route::post('/prepare', [CustomerSellController::class, 'prepareBuyOffers']);
            Route::post('/confirm', [CustomerSellController::class, 'buyOffers']);
            Route::get('/', [CustomerSellController::class, 'customerPurchases']);
            Route::get('/history', [CustomerSellController::class, 'historySell']);
            Route::get('/{sellNumber}/pickup-code', [CustomerSellController::class, 'getPurchaseCode']);
            Route::post('/{sellNumber}/cancel', [CustomerSellController::class, 'cancelPurchase']);
            Route::post('/{sell}/review', [EstablishmentReviewController::class, 'store'])
                ->missing(function () {
                    throw \App\Exceptions\BusinessRuleException::notFound(
                        'La compra especificada no existe o no fue encontrada.',
                        'RESOURCE_NOT_FOUND'
                    );
                });
            Route::post('/{sell}/claims', [CustomerPurchaseClaimController::class, 'store'])
                ->missing(function () {
                    throw \App\Exceptions\BusinessRuleException::notFound(
                        'La compra especificada no existe o no fue encontrada.',
                        'RESOURCE_NOT_FOUND'
                    );
                });
        });
        Route::get('/customer/claims', [CustomerPurchaseClaimController::class, 'index']);
        Route::post('/customer/payment/create-preference', [CustomerPaymentController::class, 'createPreference']);
        Route::post('/customer/payment/verify', [CustomerPaymentController::class, 'verifyPayment']);
        Route::delete('/customer-cart/{offerId}', [CustomerCartController::class, 'removeFromCart']);
        Route::put('/customer-cart/{offerId}', [CustomerCartController::class, 'updateCart']);
        Route::delete('/customer-cart/establishment/{establishment_id}', [CustomerCartController::class, 'clearByEstablishment']);
        Route::post('/customer/reports', [CustomerReportController::class, 'store']);
        Route::get('/my-reports', [CustomerReportController::class, 'myReports']);
    });
});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/establishment-types', [PublicDataController::class, 'establishmentTypes'])->middleware(['user.state:'.UserState::REGISTERING->value.','.UserState::DENIED_CONFIRMATION->value.','.UserState::ACTIVE->value]);
    Route::get('/user', [PublicDataController::class, 'getUser']);
    Route::get('/establishments/{id}/rating-summary', [EstablishmentReviewController::class, 'showSummary']);
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index']);
    Route::patch('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead']);
    Route::post('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead']);
    Route::get('/claims/{claim}/evidences/{evidence}', [PurchaseClaimEvidenceController::class, 'show'])
        ->missing(function () {
            throw \App\Exceptions\BusinessRuleException::notFound(
                'El reclamo o evidencia solicitada no existe.',
                'RESOURCE_NOT_FOUND'
            );
        });
});

Route::middleware(['auth:sanctum', 'role:seller'])->group(function () {
    Route::post('/food-establishment', [UserManagement::class, 'registerEstablishment'])->middleware(['user.state:'.UserState::REGISTERING->value.','.UserState::DENIED_CONFIRMATION->value]);
    Route::get('/seller/verification-summary', [EstablishmentVerificationController::class, 'summary']);

    Route::middleware(['user.state:'.UserState::REGISTERING->value.','.UserState::DENIED_CONFIRMATION->value])->group(function () {
        Route::post('/cancel-seller-registration', [UserManagement::class, 'cancelSellerRegistration']);
        Route::get('/places/search', [GooglePlacesController::class, 'searchPlaces']);
        Route::get('/places/autocomplete', [GooglePlacesController::class, 'autocomplete']);
        Route::get('/places/{placeId}', [GooglePlacesController::class, 'getPlaceDetails']);
    });

    Route::middleware('user.state:'.UserState::ACTIVE->value)->group(function () {
        Route::get('/my-establishment', [FoodEstablishmentController::class, 'getMyEstablishment']);

        Route::get('/pack-templates', [PackTemplateController::class, 'index']);
        Route::post('/pack-templates', [PackTemplateController::class, 'store']);
        Route::get('/pack-templates/{id}', [PackTemplateController::class, 'show']);
        Route::patch('/pack-templates/{id}', [PackTemplateController::class, 'update']);
        Route::delete('/pack-templates/{id}', [PackTemplateController::class, 'destroy']);

        Route::post('/packs', [PackSellerController::class, 'store']);
        Route::get('/my-packs', [PackSellerController::class, 'index']);
        Route::get('/my-packs/{id}', [PackSellerController::class, 'show']);
        Route::patch('/packs/{id}', [PackSellerController::class, 'update']);
        Route::delete('/packs/{id}', [PackSellerController::class, 'destroy']);
        Route::get('/sells', [SellerSellController::class, 'sellerSells']);
        Route::get('/seller/dashboard', [SellerDashboardController::class, 'index']);
        Route::put('/my-establishment', [FoodEstablishmentController::class, 'updateMyEstablishment']);
        Route::post('/check-customer-code', [SellerSellController::class, 'checkCustomerCode']);
        Route::post('/complete-sell/{sellNumber}', [SellerSellController::class, 'completeSell']);
        Route::post('/seller/sells/{sellNumber}/cancel', [SellerSellController::class, 'cancelSell']);
    });
});

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::middleware(['user.state:'.UserState::ACTIVE->value])->group(function () {
        Route::get('/users', [AdmUserController::class, 'index']);
        Route::get('/users/{id}', [AdmUserController::class, 'show']);
        Route::patch('/users/{id}/activate-seller', [AdmUserController::class, 'activateSeller']);
        Route::patch('/users/{id}/deactivate-seller', [AdmUserController::class, 'deactivateSeller']);
        Route::patch('/users/{id}/denie-seller', [AdmUserController::class, 'denySeller']);
        Route::get('/user/{id}/offers', [AdmOfferController::class, 'indexByUser']);
        Route::get('/adm-offers', [AdmOfferController::class, 'index']);
        Route::patch('/adm-offers/{id}/status', [AdmOfferController::class, 'update']);
        Route::get('/adm-sells', [SellController::class, 'adminSells']);
        Route::get('/adm-sells/{id}', [SellController::class, 'adminSellDetail']);
        Route::get('/adm-customer-purchases/{id}', [SellController::class, 'adminCustomerSells']);
        Route::get('/adm-establishments/types', [EstablishmentTypeController::class, 'index']);
        Route::post('/adm-establishments/types', [EstablishmentTypeController::class, 'store']);
        Route::get('/adm-establishments/types/{id}', [EstablishmentTypeController::class, 'show']);
        Route::patch('/adm-establishments/types/{id}', [EstablishmentTypeController::class, 'update']);
        Route::delete('/adm-establishments/types/{id}', [EstablishmentTypeController::class, 'destroy']);
        Route::get('/adm-establishments/types-trashed', [EstablishmentTypeController::class, 'trashed']);
        Route::patch('/adm-establishments/types/{id}/restore', [EstablishmentTypeController::class, 'restore']);
        Route::get('/adm/last-sells', [SellController::class, 'lastSells']);
        Route::get('/adm/offer-stats', [AdmOfferController::class, 'offerStats']);
        Route::get('/adm/user-stats', [AdmUserController::class, 'userStats']);
        Route::get('/adm/active-offers-count', [AdmOfferController::class, 'activeOffersCount']);
        Route::get('/adm/export-dashboard', [DashboardExportController::class, 'export']);
        Route::get('/adm/expiring-offers-count', [AdmOfferController::class, 'expiringOffersCount']);
        Route::get('/adm/reports', [AdmReportController::class, 'index']);
        Route::patch('/adm/reports/{id}/status', [AdmReportController::class, 'updateStatus']);
        Route::post('/adm/reports/{id}/take-action', [AdmReportController::class, 'takeAction']);
        Route::get('/adm/claims', [AdmPurchaseClaimController::class, 'index']);
        Route::get('/adm/claims/{claim}', [AdmPurchaseClaimController::class, 'show'])
            ->missing(function () {
                throw \App\Exceptions\BusinessRuleException::notFound(
                    'El reclamo especificado no existe.',
                    'RESOURCE_NOT_FOUND'
                );
            });
        Route::patch('/adm/claims/{claim}/under-review', [AdmPurchaseClaimController::class, 'markUnderReview'])
            ->missing(function () {
                throw \App\Exceptions\BusinessRuleException::notFound(
                    'El reclamo especificado no existe.',
                    'RESOURCE_NOT_FOUND'
                );
            });
        Route::post('/adm/claims/{claim}/resolve', [AdmPurchaseClaimController::class, 'resolve'])
            ->missing(function () {
                throw \App\Exceptions\BusinessRuleException::notFound(
                    'El reclamo especificado no existe.',
                    'RESOURCE_NOT_FOUND'
                );
            });
        Route::get('/adm/pending-establishments', [AdmUserController::class, 'pendingEstablishments']);
        Route::get('/adm/pending-establishments/{id}', [AdmUserController::class, 'showPendingEstablishment']);
        Route::post('/adm/establishments/{id}/files/{fileId}/review', [AdmUserController::class, 'reviewFile']);
        Route::post('/adm/establishments/{id}/review-documents', [AdmUserController::class, 'batchReviewDocuments']);
        Route::post('/adm/establishments/{id}/verify-google-places', [AdmUserController::class, 'verifyGooglePlaces']);
        Route::post('/adm/establishments/{id}/verify-phone-call', [AdmUserController::class, 'verifyPhoneCall']);
        Route::patch('/adm/establishments/{id}/verify', [AdmUserController::class, 'verifyEstablishment']);
        Route::patch('/adm/establishments/{id}/reject', [AdmUserController::class, 'rejectEstablishment']);
        Route::get('/admin/verification-files/{fileId}', [AdmUserController::class, 'serveVerificationFile']);
        Route::get('/adm/verification-files/{fileId}', [AdmUserController::class, 'serveVerificationFile']);
    });
});

Route::get('/test', function () {
    return 'test';
});

Route::post('/webhooks/mercadopago', [MercadoPagoWebhookController::class, 'handle']);

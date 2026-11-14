<?php

namespace App\Http\Resources;

use App\Enums\ClaimReason;
use App\Enums\ClaimStatus;
use App\Enums\PaymentStatus;
use App\Enums\SellState;
use App\Models\User;
use App\Policies\PurchaseClaimPolicy;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SellResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $review = $this->relationLoaded('review') ? $this->review : $this->review()->first();
        $isReviewed = $review !== null;
        $userRating = $review?->rating;
        $isPickedUp = (bool) $this->is_picked_up && ($this->state === SellState::PICKED_UP || $this->state === SellState::PICKED_UP->value);
        $canReview = (bool) ($isPickedUp && ! $isReviewed && $this->picked_up_at?->gte(now()->subDays(14)));

        $sellState = $this->state instanceof SellState ? $this->state->value : $this->state;
        $paymentStatusEnum = $this->payment_status instanceof PaymentStatus
            ? $this->payment_status
            : PaymentStatus::tryFrom((string) ($this->payment_status ?? PaymentStatus::APPROVED->value));
        $paymentStatus = $paymentStatusEnum?->value ?? PaymentStatus::APPROVED->value;

        $claim = $this->relationLoaded('claim') ? $this->claim : $this->claim()->first();

        $claimEligibility = ['can_claim' => false, 'reason' => null];
        $evaluatorUser = $request->user()
            ?? ($this->relationLoaded('customer') ? $this->customer : User::find($this->bought_by));

        if ($evaluatorUser) {
            $claimPolicy = app(PurchaseClaimPolicy::class);
            $attrKey = '_claim_quota_ctx_'.$evaluatorUser->id;
            $quotaContext = $request->attributes->get($attrKey);
            if ($quotaContext === null) {
                $quotaContext = $claimPolicy->buildQuotaContext($evaluatorUser);
                $request->attributes->set($attrKey, $quotaContext);
            }
            $claimEligibility = $claimPolicy->evaluateEligibility($this->resource, $evaluatorUser, null, $quotaContext);
        }

        $claimSummary = null;
        if ($claim) {
            $claimReason = $claim->reason instanceof ClaimReason
                ? $claim->reason
                : ClaimReason::tryFrom((string) $claim->reason);
            $claimStatus = $claim->status instanceof ClaimStatus
                ? $claim->status
                : ClaimStatus::tryFrom((string) $claim->status);

            $claimSummary = [
                'id' => $claim->id,
                'status' => $claimStatus?->value ?? $claim->status,
                'status_label' => $claimStatus?->label() ?? $claim->status,
                'reason' => $claimReason?->value ?? $claim->reason,
                'reason_label' => $claimReason?->label() ?? $claim->reason,
                'refund_amount' => $claim->refund_amount !== null ? (float) $claim->refund_amount : null,
                'gateway_refund_id' => $claim->gateway_refund_id,
                'refunded_at' => $claim->refunded_at,
                'reviewed_at' => $claim->reviewed_at,
                'resolution_notes' => $claim->resolution_notes,
                'created_at' => $claim->created_at,
            ];
        }

        $establishmentType = $this->foodEstablishment?->establishmentType;

        return [
            'sell_id' => $this->id,
            'state' => $sellState,
            'payment_status' => $paymentStatus,
            'payment_status_label' => $paymentStatusEnum?->label() ?? $paymentStatus,
            'payment_method' => $this->payment_method,
            'payment_id' => $this->payment_id,
            'cancelled_by' => $this->cancelled_by,
            'cancellation_reason' => $this->cancellation_reason,
            'refunded_amount' => (float) ($this->refunded_amount ?? 0),
            'refunded_at' => $this->refunded_at,
            'is_picked_up' => (bool) $this->is_picked_up,
            'picked_up_at' => $this->picked_up_at,
            'pickup_start_datetime' => $this->getPickupStartDatetime(),
            'max_pickup_datetime' => $this->max_pickup_datetime,
            'is_reviewed' => $isReviewed,
            'user_rating' => $userRating,
            'can_review' => $canReview,
            'can_claim' => (bool) $claimEligibility['can_claim'],
            'claim_ineligibility_reason' => $claimEligibility['reason'],
            'claim' => $claimSummary,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'establishment' => [
                'id' => $this->foodEstablishment?->id,
                'name' => $this->foodEstablishment?->name,
                'address' => $this->foodEstablishment?->address,
                'type' => $establishmentType ? [
                    'id' => $establishmentType->id,
                    'name' => $establishmentType->name,
                ] : null,
            ],
            'gross_amount' => $this->getGrossAmount(),
            'total_price' => $this->sellDetails?->reduce(function ($total, $detail) {
                return $total + ((int) $detail->offer_quantity * (int) $detail->pack_price);
            }, 0) ?? 0,
            'offers' => $this->sellDetails?->map(function ($detail) {
                $minimumValue = $detail->minimum_value ?? $detail->offer?->minimum_value;
                $estimatedWeightKg = $detail->estimated_weight_kg ?? $detail->offer?->estimated_weight_kg;

                return [
                    'offer_id' => $detail->offer_id,
                    'offer_quantity' => $detail->offer_quantity,
                    'pack_name' => $detail->pack_name,
                    'pack_description' => $detail->pack_description,
                    'pack_price' => $detail->pack_price,
                    'minimum_value' => $minimumValue !== null ? (float) $minimumValue : null,
                    'estimated_weight_kg' => $estimatedWeightKg !== null ? (float) $estimatedWeightKg : null,
                    'allergens' => $detail->allergens,
                ];
            })->values()->toArray() ?? [],
        ];
    }
}

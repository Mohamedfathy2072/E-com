<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $review = $this->reviews()->where('customer_id', auth()->user()->customer?->id)->where('product_id', $this->id)->first();

        $thumbnail = null;

        if ($this->pivot->color) {
            $color = $this->colors()->where('name', $this->pivot->color)->first();

            if ($color) {
                $thumbnailObj = $this->allThumbnails()->where('color_id', $color->id)->first();

                if ($thumbnailObj) {
                    $thumbnail = $thumbnailObj->thumbnail;
                }
            }
        }

        if (! $thumbnail) {
            $thumbnail = $this->thumbnail;
        }

        return [
            'id' => $this->id,
            'name' => $this->name,
            'brand' => $this->brand?->name ?? null,
            'thumbnail' => $thumbnail,
            'price' => (float) $this->pivot->price,
            'discount_price' => (float) $this->discount_price,
            'order_qty' => (int) $this->pivot->quantity,
            'color' => $this->pivot->color ?? null,
            'size' => $this->pivot->size ?? null,
            'rating' => $review ? (float) $review->rating : null,
            'pos_cart_id' => $this->pivot?->id ?? null,
        ];
    }
}

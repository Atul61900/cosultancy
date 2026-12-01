<?php

namespace App\Models;

use Database\Factories\ContactEnquiryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'email', 'phone', 'subject', 'message', 'status'])]
class ContactEnquiry extends Model
{
    /** @use HasFactory<ContactEnquiryFactory> */
    use HasFactory;

    public const STATUS_NEW = 'new';

    /**
     * Scope a query to a given status.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }
}

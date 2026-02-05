<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_number',
        'title',
        'document_type',
        'sender_unit_id',
        'receiving_unit_id',
        'file_path',
        'status',
    ];

    /**
     * Relationship: Document belongs to a sender unit
     */
    public function senderUnit()
    {
        return $this->belongsTo(Unit::class, 'sender_unit_id');
    }

    /**
     * Relationship: Document belongs to a receiving unit
     */
    public function receivingUnit()
    {
        return $this->belongsTo(Unit::class, 'receiving_unit_id');
    }

    /**
     * Check if document is incoming for a specific unit
     */
    public function isIncomingFor($unitId)
    {
        return $this->receiving_unit_id == $unitId && $this->status == 'incoming';
    }

    /**
     * Check if document is outgoing from a specific unit
     */
    public function isOutgoingFrom($unitId)
    {
        return $this->sender_unit_id == $unitId;
    }

    /**
     * Check if a user has access to this document
     */
    public function userHasAccess($user)
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $this->sender_unit_id == $user->unit_id || 
               $this->receiving_unit_id == $user->unit_id;
    }
}
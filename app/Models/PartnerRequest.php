<?php

namespace App\Models;

class PartnerRequest extends AbstractModel
{
    const STATUS = [0 => 'Mới', 1 => 'Đã liên hệ', 2 => 'Đã hợp tác', 3 => 'Từ chối'];

    protected $table = 'st_partner_requests';
    protected $fillable = ['shop_name', 'contact_name', 'phone', 'email', 'address', 'message', 'is_status', 'note'];
}

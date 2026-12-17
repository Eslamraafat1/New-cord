<?php


namespace App\Enums;



class GeneralEnums
{
    # for paginate page count.
    const perPage = 8;

    # image mimes type.
    const mimesType = 'png,jpg,jpeg,webp,mp4,gif';

    # default images.
    const  DEFAULT_IMAGE_ADMIN_PLACEHOLDER = '/assets/backend/custom/images/person.jpg';
    const  DEFAULT_IMAGE_PLACEHOLDER = '/assets/admin/custom/images/placeholder.jpg';
    const DEFAULT_VIDEO_PLACEHOLDER = 'path/to/default/video/placeholder.mp4'; // Provide the path to a default video file

    # default currency.
    const Currency = 'USD';
}

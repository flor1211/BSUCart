<?php
/**
 * Convert raw MEDIUMBLOB image to Base64 for <img> tag
 *
 * @param string|null $blob Raw image data from database
 * @return string Base64 data URI or fallback placeholder
 */
function image($blob) {
    if ($blob) {
        return 'data:image/jpeg;base64,' . base64_encode($blob);
    }
    // fallback placeholder if blob is empty
    return '../public/assets/images/img_placeholder.jpg'; // replace with your placeholder image path
}

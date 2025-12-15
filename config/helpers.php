<?php
/**
 * Convert raw MEDIUMBLOB image to Base64
 *
 * @param string|null
 * @return string
 */
function image($blob) {
    if ($blob) {
        return 'data:image/jpeg;base64,' . base64_encode($blob);
    }
    return '../public/assets/images/img_placeholder.jpg'; 
}


// ===============================
// ALERT FUNCTIONS 
// ===============================

    function notyfAlert($status, $message) {
        $_SESSION['alert'] = [
            'type' => 'notyf',
            'status' => $status,
            'message' => $message
        ];
    }

    function sweetAlert($status, $message) {
        $_SESSION['alert'] = [
            'type' => 'sweetalert',
            'status' => $status,
            'message' => $message
        ];
    }
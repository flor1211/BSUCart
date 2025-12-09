<?php
    require_once __DIR__ . '/../services/EmailService.php';

    class EmailController {
        private $emailService;

        public function __construct() {
            $this->emailService = new EmailService();
        }

        // Account verification
        public function sendAccountEmailVerification($to, $code) {
            $subject = "Account Email Verification - BatStateU Cart";
            $body = "Verification Code: {$code}";
            return $this->emailService->send($to, $subject, $body);
        }

        // Change password verification
        public function sendChangePassVerification($to, $code) {
            $subject = "Change Password Verification - BatStateU Cart";

            $body = '<div style="font-family:Segoe UI,Arial,sans-serif;background:#f4f4f4;padding:40px;">
                    <div style="max-width:700px;margin:auto;">
                        <div style="background:linear-gradient(90deg,#800000,#b71c1c);padding:22px;color:#fff;border-radius:10px 10px 0 0;">
                            <h2 style="margin:0;font-size:24px;font-weight:600;">Reset Password</h2>
                        </div>


                        <div style="background:#fff;padding:35px;border-radius:0 0 10px 10px;box-shadow:0 4px 12px rgba(0,0,0,0.1);margin-bottom:60px;">
                            <p style="font-size:16px;">Hello!,</p>
                            <p>Use the verification code below to reset your password:</p>

                            <div style="text-align:center;margin:30px 0;">
                                <span style="font-size:38px;font-weight:bold;letter-spacing:8px;color:#b71c1c;">'. $code . '</span>
                            </div>

                            <div style="background:#fff8e1;padding:15px 20px;border-left:5px solid #ff9800;margin-top:30px;">
                                This code is valid for <strong>5 minutes</strong>. If you didn’t request this, ignore the email.
                            </div>
                            <div style="text-align:center;margin-top:40px;font-size:12px;color:#777;">
                                <p>This is an automated message. Do not reply.</p>
                                <p>© 2025 BatStateU Cart</p>
                            </div>
                        </div>
                    </div>
                </div>';
                // $body = "Verification Code: {$code}";
            return $this->emailService->send($to, $subject, $body);
        }

        // Password updated notification
        public function sendPasswordChangedNotif($to) {
            $subject = "Password Updated - BatStateU Cart";
            $body = '<div style="font-family:Segoe UI,Arial,sans-serif;background:#f4f4f4;padding:40px;">
                        <div style="max-width:700px;margin:auto;">

                            <div style="background:linear-gradient(90deg,#800000,#b71c1c);padding:22px;color:#fff;border-radius:10px 10px 0 0;">
                                <h2 style="margin:0;font-size:24px;font-weight:600;">Password Reset Successful</h2>
                            </div>

                            <div style="background:#fff;padding:35px;border-radius:0 0 10px 10px;box-shadow:0 4px 12px rgba(0,0,0,0.1);margin-bottom:60px;">
                                <p style="font-size:16px;">Hello <strong>$name</strong>,</p>
                                <p>Your password has been successfully changed.</p>

                                <div style="background:#fff8e1;padding:15px 20px;border-left:5px solid #ff9800;margin-top:30px;">
                                    If this was not you, secure your account immediately.
                                </div>

                                <div style="text-align:center;margin-top:30px;">
                                    <a href="$resetLink" style="background:#800000;color:white;padding:14px 30px;border-radius:8px;text-decoration:none;font-weight:bold;display:inline-block;">Secure My Account</a>
                                </div>


                                <div style="text-align:center;margin-top:40px;font-size:12px;color:#777;">
                                    <p>This is an automated email. Please do not reply.</p>
                                    <p>© 2025 BatStateU Cart</p>
                                </div>
                            </div>
                        </div>
                    </div>';

            return $this->emailService->send($to, $subject, $body);
        }

        // Order Checkout Verification
        public function sendOrderCheckoutVerification($to, $code){
            $subject = "Checkout Verification - BatStateU Cart";
            // $body = "You are about to checkout an item/s. Verification Code: {$code}.";

            $body ='
                    <div style="font-family:Segoe UI,Arial,sans-serif; background:#f4f4f4; padding:40px;">
                        <div style="max-width:700px; margin:auto;">

                            <!-- HEADER -->
                            <div style="background:linear-gradient(90deg,#800000,#b71c1c); padding:22px; color:#fff; border-radius:10px 10px 0 0;">
                                <h2 style="margin:0; font-size:24px; font-weight:600;">Order Verification</h2>
                            </div>

                            <!-- BODY CONTENT -->
                            <div style="background:#fff; padding:35px; border-radius:0 0 10px 10px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
                                <p>Hello!,</p>
                                <p>Your order requires verification. Please enter the code below to proceed:</p>
                                <div style="text-align:center; margin:30px 0;">
                                    <span style="font-size:38px;font-weight:bold;letter-spacing:8px;color:#b71c1c;">
                                        ' . $code . '
                                    </span>
                                </div>
                                <p style="text-align:center;">
                                    This verification code is valid for <strong>5 minutes</strong>.
                                </p>

                                <div style="background:#fff8e1; padding:15px 20px; border-left:5px solid #ff9800; margin-top:30px;">
                                    <p style="margin:0;">Do not share this code with anyone.</p>
                                </div>

                                <!-- FOOTER -->
                                <div style="text-align:center; margin-top:40px; font-size:12px; color:#777;">
                                    <p>This is an automated email. Please do not reply.</p>
                                    <p>© 2025 BatStateU Cart • All Rights Reserved</p>
                                </div>

                            </div>
                        </div>
                    </div>
                ';
            return $this->emailService->send($to, $subject, $body);  
        }

        // Order confirmation
        public function sendOrderConfirmation($to, $info, $items, $orderReference) {
            $subject = "Order Confirmation - BatStateU Cart";

            $orders = '';
            $total = 0;

                foreach ($items as $item){
                    $total = $total + ($item['price'] * $item['quantity']);

                    $orders = '<tr>
                            <td align="center" style="padding:8px; border:1px solid #ccc;">1</td>

                            <td style="padding:8px; border:1px solid #ccc;">
                            <table cellpadding="4" cellspacing="0" width="100%"
                                    style="border-collapse:collapse; font-size:13px;">
                                <tr>
                                <td width="80">'. $item['product_name'] .'</td>
                                </tr>
                                <tr>
                                <td>'. $item['variation_name'] .'</td>
                                </tr>
                            </table>
                            </td>

                            <td style="padding:8px; border:1px solid #ccc;">'. $item['category_name'] .'</td>
                            <td align="center" style="padding:8px; border:1px solid #ccc;">PHP'. $item['price'] .'</td>
                            <td align="center" style="padding:8px; border:1px solid #ccc;">'. $item['quantity'] . '</td>
                            <td align="center" style="padding:8px; border:1px solid #ccc;">PHP ' . number_format(($item['price'] * $item['quantity']), 2) . '</td>
                        </tr>';
                };

            $body='<div style="font-family: Arial, sans-serif; font-size:14px; color:#333; line-height:1.6; margin:auto;">

                        <p>Hi <b>'. $info['firstname'] . " " . $info['lastname'] .'</b>,</p>

                        <p>
                            Thank you for shopping with <b>BatStateU Cart</b>!  
                            Your order has been successfully placed and is now being processed.  
                            Below are the full details of your purchase.
                        </p>

                    <p style="font-weight:bold; font-size:16px; margin-top:25px;">Order Confirmation</p>
                    <p style="margin-top:5px;">Order Summary:</p>

                    <table cellpadding="4" cellspacing="0" style="font-size:14px; color:#333;">
                        <tr>
                        <td style="width:150px;"><b>Order Reference:</b></td>
                        <td>'. $orderReference .'</td>
                        </tr>
                        <tr>
                        <td><b>Order Date:</b></td>
                        <td>'. date("F j, Y h:ia", strtotime($info['date'])) .'</td>
                        </tr>
                        <tr>
                        <td><b>Mode of Payment:</b></td>
                        <td>'. ucfirst($info['payment']) .'</td>
                        </tr>
                    </table>


                        <p style="margin-top:25px; font-weight:bold;">Items Ordered:</p>

                        <table width="100%" cellpadding="0" cellspacing="0"
                                style="border-collapse:collapse; font-family:Arial; font-size:14px; color:#333; margin-top:10px;">

                            <tr style="background:rgb(220, 53, 69) ; color:#ffffff;">
                                <th style="padding:8px; border:1px solid #ccc;">No.</th>
                                <th style="padding:8px; border:1px solid #ccc;">Product</th>
                                <th style="padding:8px; border:1px solid #ccc;">Category</th>
                                <th style="padding:8px; border:1px solid #ccc;">Price</th>
                                <th style="padding:8px; border:1px solid #ccc;">Qty</th>
                                <th style="padding:8px; border:1px solid #ccc;">Subtotal</th>
                            </tr>

                            '. $orders .'

                            <tr style="background:#f7f7f7; font-weight:bold;">
                                <td colspan="5" align="right" style="padding:10px; border:1px solid #ccc;">
                                Total
                                </td>
                                <td align="center" style="padding:10px; border:1px solid #ccc;">PHP 
                                '. number_format($total, 2).'
                                </td>
                            </tr>
                        </table>

                        <p style="margin-top:30px;">
                            We will notify you as soon as your items are ready to pick up.
                            You can track your order anytime using your account on <b>My Orders</b> tab
                        </p>

                        <p>
                            If you have any questions or need any assistance, feel free to contact us:  
                            <br><b>Email:</b> batstateunivcart@gmail.com
                            <br><b>Phone:</b> +63 9948908154
                        </p>
                        
                        <p style="margin-top:30px; font-size:12px; color:#777;">
                            Thank you for shopping with BatStateU Cart.  
                        </p>

                    </div>'
            ;
            return $this->emailService->send($to, $subject, $body);
        }

        // Orders

        //ready to pickup
        public function readytoPickupNotice($to, $name, $orderReference, $date, $note){
            $subject = "Order" .  $orderReference . " Ready to Pick Up Notice" ;
            $body = '<div style="font-family:Segoe UI,Arial,sans-serif; background:#f4f4f4; padding:40px;">
                        <div style="max-width:700px; margin:auto;">

                            <!-- HEADER -->
                            <div style="background:linear-gradient(90deg,#800000,#b71c1c); padding:22px; color:#fff; border-radius:10px 10px 0 0;">
                                <h2 style="margin:0; font-size:24px; font-weight:600;">Ready for Pickup Notice</h2>
                            </div>

                            <!-- BODY -->
                            <div style="background:#fff; padding:35px; border-radius:0 0 10px 10px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">

                                <p>Hello <strong>'. $name .'</strong>,</p>

                                <p>Your order is now <strong style="color:#2e7d32;">ready for pickup</strong>!</p>

                                <div style="margin:25px 0; padding:18px; background:#e8f5e9; border-left:5px solid #43a047;">
                                    <p style="margin:0; font-size:15px;">
                                        <strong>Order Reference:</strong> '. $orderReference .'<br>
                                        <strong>Pickup Date:</strong> '. $date .'<br>
                                        <strong>Note:</strong> '. $note .'
                                    </p>
                                </div>

                                <h3 style="margin-top:30px; font-size:18px; color:#800000;">Pickup Instructions</h3>

                                <ul style="margin-left:20px; line-height:1.6;">
                                    <li>Please bring your BatStateU ID and your order reference code.</li>
                                    <li>Failure to claim your order on the scheduled date may result in delays.</li>
                                </ul>

                                <p>If you have questions or need assistance, feel free to reach out anytime.</p>

                                <!-- FOOTER -->
                                <div style="text-align:center; margin-top:40px; font-size:12px; color:#777;">
                                    <p>This is an automated email. Please do not reply.</p>
                                    <p>© 2025 BatStateU Cart • All Rights Reserved</p>
                                </div>

                            </div>
                        </div>
                    </div>

                    ';

                return $this->emailService->send($to, $subject, $body);
        }


        // cancel
        public function cancelOrderNotice($to, $name, $orderReference, $reason){
            $subject = "Order" .  $orderReference . " Cancellation Notice" ;
            $body = '<div style="font-family:Segoe UI,Arial,sans-serif; background:#f4f4f4; padding:40px;">
                        <div style="max-width:700px; margin:auto;">

                            <!-- HEADER -->
                            <div style="background:linear-gradient(90deg,#800000,#b71c1c); padding:22px; color:#fff; border-radius:10px 10px 0 0;">
                                <h2 style="margin:0; font-size:24px; font-weight:600;">Order Cancellation Notice</h2>
                            </div>

                            <!-- BODY -->
                            <div style="background:#fff; padding:35px; border-radius:0 0 10px 10px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
                                
                                <p>Hello <strong>'. $name .'</strong>,</p>

                                <p>We regret to inform you that your order has been <strong style="color:#b71c1c;">cancelled</strong>.</p>

                                <div style="margin:25px 0; padding:18px; background:#fff3f3; border-left:5px solid #e53935;">
                                    <p style="margin:0; font-size:15px;">
                                        <strong>Order Reference:</strong>'. $orderReference .'<br>
                                        <strong>Reason:</strong> '. $reason .'
                                    </p>
                                </div>

                                <!-- REFUND PROCESS -->
                                <h3 style="margin-top:35px; font-size:18px; color:#b71c1c;">Refund Process</h3>

                                <p>
                                    If your payment was made <strong>online</strong>, your refund will be processed automatically.
                                    Please <strong>wait for your refund</strong> to be completed.
                                </p>

                                <ul style="margin-left:20px; line-height:1.6;">
                                    <li><strong>E-wallet / GCash:</strong> Refund within 1–3 business days</li>
                                    <li><strong>Debit/Credit Card:</strong> Refund within 5–15 business days</li>
                                    <li><strong>Onsite Payment:</strong> No refund needed (payment was not collected)</li>
                                </ul>

                                <p>You will receive an update once the refund is completed.</p>

                                <!-- FOOTER -->
                                <div style="text-align:center; margin-top:40px; font-size:12px; color:#777;">
                                    <p>This is an automated email. Please do not reply.</p>
                                    <p>© 2025 BatStateU Cart • All Rights Reserved</p>
                                </div>

                            </div>
                        </div>
                    </div>
                    ';

                return $this->emailService->send($to, $subject, $body);
        }

        // reject
        public function rejectOrderNotice($to, $name, $orderReference, $reason){
            $subject = "Order" . $orderReference . " Rejection Notice" ;
            $body = '<div style="font-family:Segoe UI,Arial,sans-serif; background:#f4f4f4; padding:40px;">
                        <div style="max-width:700px; margin:auto;">

                            <!-- HEADER -->
                            <div style="background:linear-gradient(90deg,#800000,#b71c1c); padding:22px; color:#fff; border-radius:10px 10px 0 0;">
                                <h2 style="margin:0; font-size:24px; font-weight:600;">Order Rejection Notice</h2>
                            </div>

                            <!-- BODY -->
                            <div style="background:#fff; padding:35px; border-radius:0 0 10px 10px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">

                                <p>Hello <strong>'. $name .'</strong>,</p>

                                <p>We’re sorry, but your order has been <strong style="color:#b71c1c;">rejected</strong> and cannot be processed.</p>

                                <div style="margin:25px 0; padding:18px; background:#fff3f3; border-left:5px solid #e53935;">
                                    <p style="margin:0; font-size:15px;">
                                        <strong>Order Reference:</strong>'. $orderReference .'<br>
                                        <strong>Reason:</strong> '. $reason .'
                                    </p>
                                </div>

                                <!-- REFUND PROCESS -->
                                <h3 style="margin-top:35px; font-size:18px; color:#b71c1c;">Refund Process</h3>

                                <p>If a payment was already made <strong>online</strong>, a refund will be issued automatically.  
                                Please <strong>wait for your refund</strong> to be processed.</p>

                                <ul style="margin-left:20px; line-height:1.6;">
                                    <li><strong>E-wallet / GCash:</strong> Refund within 1–3 business days</li>
                                    <li><strong>Debit/Credit Card:</strong> Refund within 5–15 business days</li>
                                    <li><strong>Onsite Payment:</strong> No refund needed (payment was not collected)</li>
                                </ul>

                                <p>You will receive another email once the refund is completed (if applicable).</p>

                                <!-- FOOTER -->
                                <div style="text-align:center; margin-top:40px; font-size:12px; color:#777;">
                                    <p>This is an automated email. Please do not reply.</p>
                                    <p>© 2025 BatStateU Cart • All Rights Reserved</p>
                                </div>

                            </div>
                        </div>
                    </div>
                    ';

                return $this->emailService->send($to, $subject, $body);
        }

        // Order Completed
        public function orderCompleted ($to, $name, $orderReference){
            $subject = "Order Completed";
            $body = '<div style="font-family:Segoe UI,Arial,sans-serif;background:#f4f4f4;padding:40px;">
    <div style="max-width:700px;margin:auto;">

        <!-- HEADER -->
        <div style="background:linear-gradient(90deg,#800000,#b71c1c);padding:22px;color:#fff;border-radius:10px 10px 0 0;">
            <h2 style="margin:0;font-size:24px;font-weight:600;">Order Confirmed</h2>
        </div>

        <!-- BODY -->
        <div style="background:#fff;padding:35px;border-radius:0 0 10px 10px;box-shadow:0 4px 12px rgba(0,0,0,0.1);">

            <p style="font-size:16px;">Hello <strong>'.$name.'</strong>,</p>

            <p>Thank you for your purchase! Your order has been completed.</p>

            <h3 style="font-size:18px;margin-top:25px;color:#800000;">Order Details</h3>

            <div style="border:1px solid #ddd;padding:15px;border-radius:8px;margin-top:10px;">
                <p style="margin:5px 0;"><strong>Order ID:</strong>' . $orderReference.'</p>

            </div>

            <div style="background:#fff8e1;padding:15px 20px;border-left:5px solid #ff9800;margin-top:35px;">
                If you have questions about your order, contact us at <strong>support@batstateucart.com</strong>.
            </div>

            <!-- FOOTER -->
            <div style="text-align:center;margin-top:40px;font-size:12px;color:#777;">
                <p>This is an automated message. Do not reply.</p>
                <p>© 2025 BatStateU Cart</p>
            </div>

        </div>
    </div>
</div>';
            return $this->emailService->send($to, $subject, $body);
        }
        // Account

        // Activation
        public function activateAccount ($to, $name, $reason){
            $subject = "Account Deactivation Notice";
            $body = '<div style="font-family:Segoe UI,Arial,sans-serif;background:#f4f4f4;padding:40px;">
                        <div style="max-width:700px;margin:auto;">

                            <!-- HEADER -->
                            <div style="background:linear-gradient(90deg,#800000,#b71c1c);padding:22px;color:#fff;border-radius:10px 10px 0 0;">
                                <h2 style="margin:0;font-size:24px;font-weight:600;text-align:left;">Account Activated</h2>
                            </div>

                            <!-- BODY -->
                            <div style="background:#fff;padding:35px;border-radius:0 0 10px 10px;box-shadow:0 4px 12px rgba(0,0,0,0.1);margin-bottom:60px;">

                                <p style="font-size:16px;">Hello <strong>'. $name .'</strong>,</p>

                                <p>Your BatStateU Cart account has been <strong>activated</strong>. You can now access the platform and use all available features.</p>

                                <p style="margin-top:20px;">Reason:</p>
                                <div style="background: #76df9eff; padding:15px 20px;border-left:5px solid #2fd36eff;margin:10px 0 25px;">
                                    <strong>'. $reason .'</strong>
                                </div>

                                <ul style="margin:15px 0 15px 20px;font-size:15px;line-height:1.6;color:#333;">
                                    <li>Shop and browse campus marketplace products</li>
                                    <li>Manage and track your orders</li>
                                    <li>Receive notifications and updates</li>
                                </ul>

                                <div style="text-align:center;margin-top:30px;">
                                    <a href="localhost/bsucart/public/signIn.php" style="background:#800000;color:white;padding:14px 30px;border-radius:8px;text-decoration:none;font-weight:bold;display:inline-block;">
                                        Log In Now
                                    </a>
                                </div>

                                <div style="background:#fff8e1;padding:15px 20px;border-left:5px solid #ff9800;margin-top:30px;">
                                    If you have any concerns regarding your account, please contact us at <strong>support@batstateucart.com</strong>.
                                </div>

                                <!-- FOOTER -->
                                <div style="text-align:center;margin-top:40px;font-size:12px;color:#777;">
                                    <p>This is an automated message. Do not reply.</p>
                                    <p>© 2025 BatStateU Cart</p>
                                </div>

                            </div>
                        </div>
                    </div>
                    ';
            return $this->emailService->send($to, $subject, $body);
        }

        // Deactivation
        public function deactivateAccount ($to, $name, $reason){
            $subject = "Account Deactivation Notice";
            $body = '<div style="font-family:Segoe UI,Arial,sans-serif;background:#f4f4f4;padding:40px;">
                        <div style="max-width:700px;margin:auto;">

                            <!-- HEADER -->
                            <div style="background:linear-gradient(90deg,#800000,#b71c1c);padding:22px;color:#fff;border-radius:10px 10px 0 0;">
                                <h2 style="margin:0;font-size:24px;font-weight:600;text-align:left;">
                                    Account Deactivation Notice
                                </h2>
                            </div>

                            <!-- BODY -->
                            <div style="background:#fff;padding:35px;border-radius:0 0 10px 10px;box-shadow:0 4px 12px rgba(0,0,0,0.1);margin-bottom:60px;">

                                <p style="font-size:16px;">Hello <strong>'. $name .'</strong>,</p>

                                <p>Your BatStateU Cart account has been <strong>deactivated</strong>. Because of this, you will no longer be able to access your account or use any platform features.</p>
                                
                                <p style="margin-top:20px;">Reason:</p>
                                <div style="background:#ffebee;padding:15px 20px;border-left:5px solid #d32f2f;margin:10px 0 25px;">
                                    <strong>'. $reason .'</strong>
                                </div>

                                <p style="margin-top:20px;">Deactivation may occur due to:</p>
                                <ul style="margin:10px 0 15px 20px;font-size:15px;line-height:1.6;color:#333;">
                                    <li>User-requested account closure</li>
                                    <li>Violation of platform rules</li>
                                    <li>Security-related concerns or suspicious activity</li>
                                </ul>

                                <div style="background:#fff8e1;padding:15px 20px;border-left:5px solid #ff9800;margin-top:30px;">
                                    If you believe this action was made in error or you wish to appeal, please contact us at 
                                    <strong>support@batstateucart.com</strong>.
                                </div>

                                <!-- FOOTER -->
                                <div style="text-align:center;margin-top:40px;font-size:12px;color:#777;">
                                    <p>This is an automated message. Please do not reply.</p>
                                    <p>© 2025 BatStateU Cart</p>
                                </div>

                            </div>
                        </div>
                    </div>
                    ';
            return $this->emailService->send($to, $subject, $body);
        }


    }

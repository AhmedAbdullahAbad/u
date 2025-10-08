<?php

declare(strict_types=1);

return [
    'registration_otp' => [
        'subject' => 'Verification Code',
        'greeting' => 'Welcome ',
        'welcome_message' => '<b>We are excited to have you on Brooder 369! 🎉</b>',
        'subject_message' => '<b>To verify your account and start using our services, please enter the following verification code on the corresponding page:</b>',
        'not_me' => 'If you didn’t request to reset your password, you can safely ignore this email',
        'hope_message' => '<b>You will find a special place in <span style="font-weight: bold;color: #3f2f7b;">Boorder 369</span>, where you will offer services or get them from other service providers and accomplish your goals!</b>',
        'support_message' => '<b>Note:</b> If you didn’t register an account or need help, don’t hesitate to reach out to us. Our team is here to support you',
        'team' => 'Best regards,<br>Team',
    ],

    'forget_password' => [
        'subject' => 'Forget Password',
        'greeting' => 'Welcome [:name]',
        'welcome_message' => '<b>If you’ve forgotten your password, don’t worry. You can regain access to your account by resetting your password. Please input the following code:</b>',
        'subject_message' => 'If you didn’t request to reset your password, you can safely ignore this email',
        'message' => '<b>You will find a special place in <span style="font-weight: bold;color: #3f2f7b;">Boorder 369</span>, where you will offer services or get them from other service providers and accomplish your goals!</>b',
        'note' => '<b>Note:</b> If you didn’t register an account or need help, don’t hesitate to reach out to us. Our team is here to support you',
        'team' => 'Best regards,<br>Team',
    ],

    'reset_password' => [
        'subject' => 'Password has been successfully recovered',
        'title' => '<b>Your Password Was Reset Successfully</b>',
        'subject_message' => 'Your password has been reset using the verification code we sent to your mobile number. You can now access your account again.',
        'label' => 'Login',
        'note' => '<b>Note:</b> If you did request to reset you password, please contact technical support immediately.',
        'team' => 'Best regards,<br>Team',
    ],

    'delete_account' => [
        'subject' => 'Your Account was Deleted Successfully',
        'greeting' => 'Welcome ',
        'sub_subject' => 'Your account has been successfully deleted as per your request.',
        'farewell_title' => 'We’re sorry to see you go, and we’re always happy to serve you in the future.',
        'support_message' => 'If you wish to restore your account, you can contact technical support.',
        'hope_message' => 'All the best to you,',
        'team' => 'Best Regards,<br> Team of',
    ],
];

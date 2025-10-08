<?php

declare(strict_types=1);

return [
    'record_not_found' => 'Record not found',
    'route_not_found' => 'API route not found',
    'page_not_found' => 'Page not found',
    'bad_request' => 'Bad request',
    'login_required' => 'You have to login',
    'forbidden' => 'You are unauthorized for this action',
    'internal_server_error' => 'Internal server error.',
    'agenda' => [
        'speaker_not_found' => 'Uninvited speakers cannot be added to this agenda',
        'supervisor_not_found' => 'Uninvited supervisor cannot be added to this agenda',
        'supervisor_not_allowed' => "You cannot add supervisors to this event's sessions",
        'speaker_not_allowed' => 'You cannot add speakers to this event sessions',
    ],
    'event_ended' => "You cannot edit an ended event's information",
    'speaker_not_allowed' => 'You are not authorized to perform this action',
    'file_not_uploaded' => 'You have to upload a file',
    'already_verified' => 'You have already verified your email',
    'invalid_otp' => 'Invalid OTP',
    'wrong_otp' => 'the OTP code is incorrect',
    'expired_otp' => 'the OTP code is expired',
    'too-many-tries' => 'You have surpassed the number of permitted attempts try again after :m ',
    'ether-email-or-phone' => 'You have to enter either email or phone number',
    'customer_account_exists' => 'You already have a customer account',
    'customer_account_not_exists' => 'You do not have a customer account',
    'provider_account_exists' => 'You already have a provider account',
    'provider_account_not_exists' => 'You do not have a provider account',
    'service' => [
        'price_exceeds_limit' => 'The price must not be greater than :max SAR.',
        'price_must_be_multiple_of_five' => 'The price must be a multiple of the number 5',
        'gallery_empty' => 'You must add at least one image',
        'max_services_limit' => 'You have reached the maximum number of services',
    ],
    'not_first_time_login' => 'You cannot perform this action anymore',

    'upgrades' => [
        'too_many_upgrades' => 'There are too many upgrades for this service',
    ],

    'withdrawal_request' => [
        'not_pending' => 'The withdrawal request is not currently pending. Please check the status of the request.',
        'not_approved' => 'The withdrawal request is not currently approved. Please check the status of the request.',
    ],

    'balance_not_enough' => 'The wallet must contain 200 or more',
    'no_balance' => 'There is no balance in the wallet',
    'order_processing' => 'You cannot perform this action while there is an order being processed',
    'max_bank_accounts' => 'You cannot add more than 5 bank accounts',
    'service_deliveries' => [
        'status_not_in_progress' => 'The service delivery status is not in progress',
        'status_not_pending' => 'The service delivery status is not in pending',
        'status_not_new' => 'The service delivery status is not new',
        'wallet_not_enough_balance' => 'There is not enough balance in the wallet',
        'cancel_service_delivery_request_exists' => 'there is already a cancel service delivery request for this service',
        'service_delivery_is_cancelled' => 'the service delivery is already canceled',
        'not_respondable' => 'You cannot respond to this service delivery',
        'cancel_service_delivery_status_not_pending' => 'The cancel service delivery request status is not in pending',
        'cancel_service_delivery_request_not_allowed' => 'You cannot cancel this service delivery',
        'status_not_reviewing' => 'The service delivery status is not in reviewing',
        'wallet_has_enough_balance' => 'You cannot pay, you have enough balance in the wallet',
    ],
    'reviews' => [
        'already_replied' => 'You have already replied to this review',
        'already_reviewed' => 'You have already reviewed this order',
    ],
    'provider' => [
        'already_trusted' => 'This provider is already trusted.',
        'not_eligible_for_trust' => 'Only Excellent Providers can be trusted.',
        'account_not_rejected' => 'This account is not rejected.',
    ],
    'issue_reports' => [
        'already_resolved' => 'This issue report has already been resolved',
    ],
    'delete_account' => [
        'has_processing_orders' => 'Your account cannot be deleted. You have a payment under processing.',
        'has_pending_service_deliveries' => 'Your account cannot be deleted. You still have uncompleted orders.',
        'has_balance' => "Your account cannot be deleted. You must withdraw your wallet's remaining balance first.",
        'has_pending_withdrawals' => 'Your account cannot be deleted. You still have a pending withdrawal request.',
        'not_pending' => 'The account deletion request is not currently pending. Please check the status of the request.',
        'pending' => 'You cannot perform this action while an account deletion request is pending.',
        'already_exists' => 'You already have a pending account deletion request. Please wait for it to be processed.',
        'pending_deletion' => 'You already have a pending account deletion request. Please wait for it to be processed.',
        'account_inactive' => 'This account is inactive; therefore, you cannot approve or reject the account deletion request',
    ],
    'issue_report' => [
        'already_exists' => 'You have already submitted a report for this service delivery.',
    ],
    'discount_value_percentage' => 'The discount value must not exceed 100 when discount type is percentage',
    'global_usage_limit' => 'The :attribute must be empty when the global usage limit is disabled',
    'issue_reports_media_not_found' => 'The issue report file was not found.',
    'issue_message_media_not_found' => 'Issue message media not found.',
    'provider_media_not_found' => 'The provider file was not found.',
    'coupon' => [
        'invalid_coupon' => 'The discount coupon either does not exist, is not active, or you are not authorized to use it.',
    ],
    'exists_role_has_users' => 'You cannot delete a role that has users',
    'permission' => [
        'denied' => 'You do not have permission to perform this action',
    ],
    'provider_account_not_active' => 'The provider account is not active.',
    'invalid_user_type' => 'Invalid user type',
    'account_should_be_active_to_deactivate' => 'The account must be active in order to be deactivated',
    'account_already_active' => 'The account is already active',
    'provider_account_deleted' => 'Provider account has already been deleted',
];

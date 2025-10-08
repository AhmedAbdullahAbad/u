<?php

declare(strict_types=1);

return [
    'services' => [
        'accepted' => [
            'title' => 'Service addition accepted',
            'content' => 'Your service :name has been approved by the admin',
        ],
        'rejected' => [
            'title' => 'Service addition rejected',
            'content' => 'Your service :name has been rejected by the admin',
        ],
    ],
    'upgrades' => [
        'accepted' => [
            'title' => 'Upgrade addition accepted',
            'content' => 'The upgrades added to the service :name have been approved by the admin',
        ],
        'rejected' => [
            'title' => 'Upgrade addition rejected',
            'content' => 'The upgrades added to the service :name have been rejected by the admin',
        ],
        'new' => [
            'title' => 'New Upgrade',
            'content' => 'A new upgrade has been added to the service :service_title',
        ],
        'updated' => [
            'title' => 'Upgrade Update',
            'content' => 'An upgrade of the service :service_title has been updated',
        ],
    ],
    'withdrawal_request' => [
        'new' => [
            'title' => 'Withdrawal Request',
            'content' => 'The user :name has requested to withdraw their money from the wallet',
        ],
        'accepted' => [
            'title' => 'Balance withdrawal accepted',
            'content' => 'Your request to delete your account has been approved by the admin',
        ],
        'rejected' => [
            'title' => 'Balance withdrawal rejected',
            'content' => 'Your request to delete your account has been rejected by the admin',
        ],
        'completed' => [
            'title' => 'Balance withdrawal completed',
            'content' => 'The wallet balance has been transferred to your bank account',
        ],
    ],
    'order' => [
        'status' => [
            'new' => [
                'title' => 'New order',
                'content' => 'A new order has been created',
            ],
            'in_progress' => [
                'title' => 'Order in-progress',
                'content' => 'The service provider has changed the status of the order :name to In Progress',
            ],
            'reviewing' => [
                'title' => 'Order under review',
                'content' => 'The service provider has sent the order :name for review',
            ],
            'completed' => [
                'title' => 'Completed order',
                'content' => 'The client has received the order :name',
            ],
            'completed_auto' => [
                'content' => 'the order :name has been completed automatically',
            ],
        ],
        'order_update_request' => [
            'title' => 'Modification request',
            'content' => 'The client has sent a modification request on the order :name',
        ],
        'cancel_request' => [
            'provider' => [
                'cancelled' => [
                    'title' => 'Cancel order',
                    'content' => 'The :name order has been cancelled by the client',
                ],
                'rejected' => [
                    'title' => 'Order cancellation rejected',
                    'content' => 'Your request to cancel the order :name has been rejected by the client',
                ],
                'accepted' => [
                    'title' => 'Order cancellation accepted',
                    'content' => 'Your request to cancel the order :name has been accepted by the client',
                ],
                'requested' => [
                    'title' => 'Request order cancellation',
                    'content' => 'The client has sent a request to cancel the order :name',
                ],
            ],
            'customer' => [
                'cancelled' => [
                    'title' => 'Cancel order',
                    'content' => 'The :name order has been cancelled by the service provider',
                ],
                'rejected' => [
                    'title' => 'Order cancellation rejected',
                    'content' => 'Your request to cancel the order :name has been rejected by the service provider',
                ],
                'accepted' => [
                    'title' => 'Order cancellation accepted',
                    'content' => 'Your request to cancel the order :name has been accepted by the service provider',
                ],
                'requested' => [
                    'title' => 'Request order cancellation',
                    'content' => 'The service provider has sent a request to cancel the order :name',
                ],
            ],
        ],
    ],
    'account' => [
        'accepted' => [
            'title' => 'Provider account accepted',
            'content' => 'Your service provider account has been approved by the admin',
        ],
        'rejected' => [
            'title' => 'Provider account rejected',
            'content' => 'Your service provider account has been rejected by the admin',
        ],
    ],
    'issue_report' => [
        'new' => [
            'title' => 'New Abuse Report',
            'content' => 'The user :name has sent a report on the order :order_number',
        ],
        'reply' => [
            'title' => 'Issue Report',
            'content' => 'The admin replied to the abuse report about order #:order_number',
        ],
    ],
    'provider' => [
        'new' => [
            'title' => 'New Service Provider',
            'content' => 'A new service provider has registered in the platform',
        ],
    ],
    'service' => [
        'new' => [
            'title' => 'New Service',
            'content' => 'The service provider :name has added a new service',
        ],
        'updated' => [
            'title' => 'Service Update',
            'content' => 'The service provider :name has updated the service :title',
        ],
    ],
    'delete_account' => [
        'new' => [
            'title' => 'Account Deletion Request',
            'content' => 'The user :name has requested to delete their account',
        ],
    ],

    'payment' => [
        'has_issue' => [
            'title' => 'Payment Issue',
            'content' => 'There is an issue with the payment for order :order_number',
        ],
    ],
];

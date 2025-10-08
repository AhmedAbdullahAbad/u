<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */
    'phone' => 'The :attribute must be a valid phone number for a country code.',
    'accepted' => 'The :attribute must be accepted.',
    'accepted_if' => 'The :attribute must be accepted when :other is :value.',
    'active_url' => 'The :attribute is not a valid URL.',
    'after' => 'The :attribute must be a date after :date.',
    'after_or_equal' => 'The :attribute must be a date after or equal to :date.',
    'alpha' => 'The :attribute must only contain letters.',
    'alpha_dash' => 'The :attribute must only contain letters, numbers, dashes and underscores.',
    'alpha_num' => 'The :attribute must only contain letters and numbers.',
    'array' => 'The :attribute must be an array.',
    'before' => 'The :attribute must be a date before :date.',
    'before_or_equal' => 'The :attribute must be a date before or equal to :date.',
    'between' => [
        'array' => 'The :attribute must have between :min and :max items.',
        'file' => 'The :attribute must be between :min and :max kilobytes.',
        'numeric' => 'The :attribute must be between :min and :max.',
        'string' => 'The :attribute must be between :min and :max characters.',
    ],
    'boolean' => 'The :attribute field must be true or false.',
    'confirmed' => 'The :attribute confirmation does not match.',
    'current_password' => 'The password is incorrect.',
    'date' => 'The :attribute is not a valid date.',
    'date_equals' => 'The :attribute must be a date equal to :date.',
    'date_format' => 'The :attribute does not match the format :format.',
    'declined' => 'The :attribute must be declined.',
    'declined_if' => 'The :attribute must be declined when :other is :value.',
    'different' => 'The :attribute and :other must be different.',
    'digits' => 'The :attribute must be :digits digits.',
    'digits_between' => 'The :attribute must be between :min and :max digits.',
    'dimensions' => 'The :attribute has invalid image dimensions.',
    'distinct' => 'The :attribute field has a duplicate value.',
    'doesnt_end_with' => 'The :attribute may not end with one of the following: :values.',
    'doesnt_start_with' => 'The :attribute may not start with one of the following: :values.',
    'email' => 'The :attribute must be a valid email address.',
    'ends_with' => 'The :attribute must end with one of the following: :values.',
    'enum' => 'The selected :attribute is invalid.',
    'exists' => 'The selected :attribute is invalid.',
    'file' => 'The :attribute must be a file.',
    'filled' => 'The :attribute field must have a value.',
    'gt' => [
        'array' => 'The :attribute must have more than :value items.',
        'file' => 'The :attribute must be greater than :value kilobytes.',
        'numeric' => 'The :attribute must be greater than :value.',
        'string' => 'The :attribute must be greater than :value characters.',
    ],
    'gte' => [
        'array' => 'The :attribute must have :value items or more.',
        'file' => 'The :attribute must be greater than or equal to :value kilobytes.',
        'numeric' => 'The :attribute must be greater than or equal to :value.',
        'string' => 'The :attribute must be greater than or equal to :value characters.',
    ],
    'image' => 'The :attribute must be an image.',
    'in' => 'The selected :attribute is invalid.',
    'in_array' => 'The :attribute field does not exist in :other.',
    'integer' => 'The :attribute must be an integer.',
    'ip' => 'The :attribute must be a valid IP address.',
    'ipv4' => 'The :attribute must be a valid IPv4 address.',
    'ipv6' => 'The :attribute must be a valid IPv6 address.',
    'json' => 'The :attribute must be a valid JSON string.',
    'lt' => [
        'array' => 'The :attribute must have less than :value items.',
        'file' => 'The :attribute must be less than :value kilobytes.',
        'numeric' => 'The :attribute must be less than :value.',
        'string' => 'The :attribute must be less than :value characters.',
    ],
    'lte' => [
        'array' => 'The :attribute must not have more than :value items.',
        'file' => 'The :attribute must be less than or equal to :value kilobytes.',
        'numeric' => 'The :attribute must be less than or equal to :value.',
        'string' => 'The :attribute must be less than or equal to :value characters.',
    ],
    'mac_address' => 'The :attribute must be a valid MAC address.',
    'max' => [
        'array' => 'The :attribute must not have more than :max items.',
        'file' => 'The :attribute must not be greater than :max kilobytes.',
        'numeric' => 'The :attribute must not be greater than :max.',
        'string' => 'The :attribute must not be greater than :max characters.',
    ],
    'max_digits' => 'The :attribute must not have more than :max digits.',
    'mimes' => 'The :attribute must be a file of type: :values.',
    'mimetypes' => 'The :attribute must be a file of type: :values.',
    'min' => [
        'array' => 'The :attribute must have at least :min items.',
        'file' => 'The :attribute must be at least :min kilobytes.',
        'numeric' => 'The :attribute must be at least :min.',
        'string' => 'The :attribute must be at least :min characters.',
    ],
    'min_digits' => 'The :attribute must have at least :min digits.',
    'missing' => 'The :attribute field must be missing.',
    'missing_if' => 'The :attribute field must be missing when :other is :value',
    'missing_unless' => 'The :attribute field must be missing unless :other is :value',
    'missing_with' => 'The :attribute field must be missing when :values is present',
    'missing_with_all' => 'The :attribute field must be missing when :values are present',
    'multiple_of' => 'The :attribute must be a multiple of :value.',
    'not_in' => 'The selected :attribute is invalid.',
    'not_regex' => 'The :attribute format is invalid.',
    'numeric' => 'The :attribute must be a number.',
    'password' => [
        'letters' => 'The :attribute must contain at least one letter.',
        'mixed' => 'The :attribute must contain at least one uppercase and one lowercase letter.',
        'numbers' => 'The :attribute must contain at least one number.',
        'symbols' => 'The :attribute must contain at least one symbol.',
        'uncompromised' => 'The given :attribute has appeared in a data leak. Please choose a different :attribute.',
    ],
    'present' => 'The :attribute field must be present.',
    'prohibited' => 'The :attribute field is prohibited.',
    'prohibited_if' => 'The :attribute field is prohibited when :other is :value.',
    'prohibited_unless' => 'The :attribute field is prohibited unless :other is in :values.',
    'prohibits' => 'The :attribute field prohibits :other from being present.',
    'regex' => 'The :attribute format is invalid.',
    'required' => 'The :attribute field is required.',
    'required_array_keys' => 'The :attribute field must contain entries for: :values.',
    'required_if' => 'The :attribute field is required when :other is :value.',
    'required_if_accepted' => 'The :attribute field is required when :other is accepted.',
    'required_unless' => 'The :attribute field is required unless :other is in :values.',
    'required_with' => 'The :attribute field is required when :values is present.',
    'required_with_all' => 'The :attribute field is required when :values are present.',
    'required_without' => 'The :attribute field is required when :values is not present.',
    'required_without_all' => 'The :attribute field is required when none of :values are present.',
    'same' => 'The :attribute and :other must match.',
    'size' => [
        'array' => 'The :attribute must contain :size items.',
        'file' => 'The :attribute must be :size kilobytes.',
        'numeric' => 'The :attribute must be :size.',
        'string' => 'The :attribute must be :size characters.',
    ],
    'starts_with' => 'The :attribute must start with one of the following: :values.',
    'string' => 'The :attribute must be a string.',
    'timezone' => 'The :attribute must be a valid timezone.',
    'unique' => 'The :attribute has already been taken.',
    'uploaded' => 'The :attribute failed to upload.',
    'url' => 'The :attribute must be a valid URL.',
    'uuid' => 'The :attribute must be a valid UUID.',
    'enum_value' => 'The :attribute is not in the list',
    'imports' => [
        'name' => [
            'required' => 'There are messing data, the file must contain the names and emails',
        ],
        'email' => [
            'required' => 'There are messing data, the file must contain the names and emails',
        ],
    ],
    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'name' => [
            'regex' => 'The :attribute must contain only letters',
            'min' => 'The length of the :attribute must be at least :min characters',
            'max' => 'The :attribute must not be more than :max characters ',
        ],
        'password' => [
            'min' => 'The length of the :attribute must be at least :min characters',
        ],
        'current_password' => [
            'min' => 'The length of the :attribute must be at least :min characters',
        ],
        'new_password' => [
            'min' => 'The length of the :attribute must be at least :min characters',
        ],
        'code' => [
            'unique' => 'The code already exists',
        ],
        'city_id' => [
            'prohibited' => 'You cannot choose a city if you are not a resident',
            'exists' => 'The selected city is not available',
            'integer' => 'The selected city is not available',
        ],
        'phone' => [
            'regex' => 'The :attribute must only contain numbers',
            'digits_between' => 'The :attribute must be between 8 and 15 digits.',
            'phone' => 'The :attribute must be a valid phone number for a country code.',
            'required_without' => 'The :attribute field is required.',
        ],
        'email' => [
            'email' => 'This email is not correct',
            'unique' => 'This :attribute already exists',
            'required_without' => 'The :attribute field is required.',
        ],
        'company' => [
            'min' => 'The :attribute field must not be less than :min characters',
        ],
        'job' => [
            'min' => 'The :attribute field must not be less than :min characters',
        ],
        'bio' => [
            'min' => 'The :attribute field must not be less than :min characters',
        ],
        'social_accounts' => [
            '*' => [
                'name' => [
                    'in' => 'The selected :attribute name is not found',
                ],
                'url' => [
                    'url' => 'This :attribute format is not correct',
                ],
            ],
        ],
        'materials' => [
            '*' => [
                'file' => [
                    'max' => 'The :attribute must not be more than 4 MB',
                ],
                'title' => [
                    'distinct' => 'Materials must not have duplicated names',
                ],
            ],
        ],
        'file' => [
            'max' => 'The :attribute must not be more than 4 MB',
        ],
        'picture' => [
            'max' => [
                'file' => 'The :attribute must not be greater than 2 megabyte',
            ],
        ],
        'location' => [
            'min' => 'The length of the :attribute must be at least :min characters',
            'max' => 'The :attribute must not be more than :max characters ',
        ],
        'description' => [
            'min' => 'The length of the :attribute must be at least :min characters',
            'max' => 'The :attribute must not be more than :max characters ',
        ],
        'start_at' => [
            'before' => 'The :attribute must be before the :date.',
        ],
        'end_at' => [
            'after' => 'The :attribute must be after the :date.',
        ],
        'otp' => [
            'digits' => 'The verification code must be 4 digits',
        ],
        'array' => [
            'unique' => ':attribute must not have duplicated names',
        ],
        'logo' => [
            'max' => [
                'file' => 'The logo must not be more than 1MB',
            ],
        ],
        'banner' => [
            'max' => [
                'file' => 'The banner must not be more than 3MB',
            ],
        ],

        'ar' => [
            'regex' => 'The :attribute must contain only Arabic letters',
        ],
        'en' => [
            'regex' => 'The :attribute must contain only English letters',
        ],

        'nationality_id' => [
            'required' => 'The :attribute field is required.',
            'exists' => 'The selected :attribute is invalid.',
            'integer' => 'The :attribute must be an integer.',
        ],

        'authorization_form' => [
            'required_if' => 'The :attribute is required when the account type is establishment.',
        ],

        'commercial_file' => [
            'required_if' => 'The :attribute is required when the account type is establishment.',
        ],

        'tax_file' => [
            'required_if' => 'The :attribute is required when the account type is establishment.',
        ],
        'price' => [
            'min' => 'The minimum :attribute allowed is 5, Please enter a :attribute of 5 or higher',
        ],
        'new_skills.*' => [
            'min' => 'The skill must not be less than :min characters.',
            'max' => 'The skill must not be more than :max characters.',
            'string' => 'The skill must be a string.',
        ],
        'old_skills.*' => [
            'exists' => 'The selected old skill is invalid.',
        ],
        'password_confirmation' => [
            'same' => 'The :other confirmation does not match.',
        ],
        'title' => [
            'regex' => 'The :attribute must not contain any numbers or special characters',
        ],
        'additional_instructions' => [
            'min' => 'The :attribute must not be less than 2 characters',
            'max' => 'The :attribute must not be more than 500 characters',
        ],
        'delivery_unit' => [
            'in' => 'The selected delivery unit is invalid.',
        ],
        'delivery_time' => [
            'required' => 'The :attribute field is required.',
            'min' => 'The :attribute must not be less than :min',
        ],
        'new_key_words.*' => [
            'max' => 'Keywords must not be more than :max characters',
        ],
        'subcategory_id' => [
            'required' => ':attribute is required.',
            'exists' => 'The selected :attribute is invalid.',
            'integer' => ':attribute must be an integer.',
        ],
        'main_poster' => [
            'required' => ':attribute is required.',
            'mimes' => ':attribute must be a file of type: jpg, jpeg, png, gif.',
            'max' => ':attribute must not be greater than 2MB.',
        ],
        'gallery' => [
            'required' => 'You must upload at least one image of the :attribute',
            'max' => 'The gallery must not have more than 3 images',
        ],
        'gallery.*' => [
            'mimes' => 'The :attribute must be a file of type: jpg, jpeg, png, gif.',
            'max' => 'The :attribute must not be greater than 2MB.',
        ],
        'video' => [
            'mimes' => 'The :attribute must be a file of type: mp4.',
            'max' => ':attribute must not be greater than 10MB.',
        ],
        'upgrades.*' => [
            'title' => [
                'required' => ':attribute is required',
                'min' => 'The :attribute must be at least :min characters',
                'max' => 'The :attribute must not exceed :max characters',
            ],
            'price' => [
                'required' => ':attribute is required',
            ],
            'delivery_unit' => [
                'required' => 'The :attribute for the upgrade\'s delivery time is required',
                'in' => 'This :attribute for the upgrade\'s delivery time doesn\'t exist',
            ],
            'delivery_time' => [
                'required' => 'Upgrade :attribute is required',
                'min' => 'Upgrade\'s :attribute must not be less than 1',
                'integer' => 'Upgrade\'s :attribute must be a number',
            ],
        ],
        'avatar' => [
            'max' => 'The :attribute must not be greater than 2MB',
        ],
        'skills' => [
            'required' => 'Skill is required',
            'min' => 'The skill must not be less than :min characters',
            'max' => 'The skill must not be more than :max characters',
        ],
        'authorization_form.*' => [
            'max' => 'The :attribute must not be greater than 2MB.',
        ],
        'commercial_file.*' => [
            'max' => 'The :attribute must not be greater than 2MB.',
        ],
        'tax_file.*' => [
            'max' => 'The :attribute must not be greater than 2MB.',
        ],
        'upgrades_edit.*' => [
            'id' => [
                'required' => 'The :attribute is required.',
            ],
            'title' => [
                'required' => 'The :attribute is required.',
                'min' => 'The length of the :attribute must be at least :min characters',
                'max' => 'The :attribute must not be more than :max characters ',
            ],
            'price' => [
                'required' => 'The :attribute is required.',
            ],
            'delivery_unit' => [
                'required' => 'The :attribute for the upgrade delivery time is required.',
                'in' => 'The selected :attribute is invalid.',
            ],
            'delivery_time' => [
                'required' => 'The :attribute for the upgrade is required.',
                'integer' => 'The :attribute for the upgrade must be an integer.',
            ],
        ],
        'reasons.*' => [
            'exists' => 'The selected :attribute does not exist.',
        ],
        'collection' => [
            'required' => 'The :attribute field is required.',
            'in' => 'The selected :attribute is invalid.',
        ],
    ],
    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [
        'name' => 'Name',
        'username' => 'Username',
        'email' => 'Email',
        'password' => 'Password',
        'password_confirmation' => 'Password Confirmation',
        'mobile' => 'Mobile',
        'city_id' => 'City',
        'code' => 'code',
        'real_name' => 'Real name',
        'birth_date' => 'Birth date',
        'picture' => 'Picture',
        'city' => 'City',
        'current_password' => 'Current Password',
        'new_password' => 'New Password',
        'expires_at' => 'Expiry Date',
        'description_ar' => 'Arabic Description',
        'description_en' => 'English Description',
        'latitude' => 'Latitude',
        'longitude' => 'Longitude',
        'location' => 'Location',
        'logo' => 'Logo',
        'banner' => 'Banner',
        'primary_color' => 'Primary Color',
        'secondary_color' => 'Secondary Color',
        'company' => 'Company',
        'job' => 'Job',
        'bio' => 'Bio',
        'social_accounts' => [
            '*' => [
                'name' => 'account',
                'url' => 'URL',
            ],
        ],
        'name_en' => 'English name',
        'name_ar' => 'Arabic name',
        'start_at' => 'starting time',
        'end_at' => 'ending time',
        'materials' => 'Materials',
        'materials.*.file' => 'file',
        'materials.*.title' => 'Title',
        'title_ar' => 'Title',
        'content_ar' => 'Content',
        'file' => 'file',
        'event_ids' => 'Event list',
        'event_ids.*' => 'Event id',
        'is_joined' => 'is joined',
        'order_by' => 'order by',
        'per_page' => 'per page',
        'image' => 'image',
        'first_name' => 'first name',
        'last_name' => 'last name',
        'nationality_id' => 'nationality',
        'account_type' => 'account type',
        'contact_email' => 'contact email',
        'establishment_date' => 'birth date',
        'establishment' => 'establishment',
        'authorization_form' => 'authorization form',
        'commercial_file' => 'commercial file',
        'tax_file' => 'tax file',
        'price' => 'price',
        'additional_instructions' => 'additional instructions',
        'delivery_unit' => 'delivery unit',
        'delivery_time' => 'delivery time',
        'subcategory_id' => 'Subcategory',
        'main_poster' => 'Main Poster',
        'gallery' => 'gallery',
        'video' => 'video',
        'upgrades.*.title' => 'Upgrade title',
        'upgrades.*.price' => 'Upgrade price',
        'upgrades.*.delivery_unit' => 'delivery unit',
        'upgrades.*.delivery_time' => 'delivery time',
        'avatar' => 'Profile image',
        'authorization_form.*' => 'authorization form',
        'commercial_file.*' => 'commercial register',
        'tax_file.*' => 'tax registration file',
        'gallery.*' => 'gallery images',
        'old_key_words.*' => 'key word',
        'upgrades_edit.*.id' => 'Upgrade id',
        'upgrades_edit.*.title' => 'Upgrade title',
        'upgrades_edit.*.price' => 'Upgrade price',
        'upgrades_edit.*.delivery_unit' => 'delivery unit',
        'upgrades_edit.*.delivery_time' => 'delivery time',
        'upgrades_delete.*' => 'Upgrade id',
        'custom_reason' => 'cuadsdasdasdstom reason',
        'issue_types.*' => 'Issue type',
        'issue_types' => 'Issue type',
        'attachments.*' => 'Attachment',
        'attachments' => 'Attachment',
        'reasons' => 'reasons',
        'reasons.*' => 'reason for deletion',
        'collection' => 'collection',
    ],
];

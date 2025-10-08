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
    'phone' => 'يجب أن يكون رقم :attribute صالح لرمز البلد.',
    'accepted' => 'يجب قبول :attribute.',
    'active_url' => ':attribute لا يُمثّل رابطا صحيحا.',
    'after' => 'يجب على :attribute أن يكون تاريخًا لاحقًا للتاريخ :date.',
    'after_or_equal' => ':attribute يجب أن يكون تاريخاً لاحقاً أو مطابقاً للتاريخ :date.',
    'alpha' => 'يجب أن لا يحتوي :attribute سوى على حروف.',
    'alpha_dash' => 'يجب أن لا يحتوي :attribute سوى على حروف، أرقام ومطّات.',
    'alpha_num' => 'يجب أن يحتوي :attribute على حروفٍ وأرقامٍ فقط.',
    'array' => 'يجب أن يكون :attribute ًمصفوفة.',
    'before' => 'يجب على :attribute أن يكون تاريخًا سابقًا للتاريخ :date.',
    'before_or_equal' => ':attribute يجب أن يكون تاريخا سابقا أو مطابقا للتاريخ :date.',
    'current_password' => 'كلمة المرور الحالية غير صحيحة.',
    'between' => [
        'numeric' => 'يجب أن تكون قيمة :attribute بين :min و :max.',
        'file' => 'يجب أن يكون حجم الملف :attribute بين :min و :max كيلوبايت.',
        'string' => 'يجب أن يكون عدد حروف النّص :attribute بين :min و :max.',
        'array' => 'يجب أن يحتوي :attribute على عدد من العناصر بين :min و :max.',
    ],
    'boolean' => 'يجب أن تكون قيمة :attribute إما true أو false .',
    'confirmed' => 'حقل التأكيد غير مُطابق للحقل :attribute.',
    'date' => ':attribute ليس تاريخًا صحيحًا.',
    'date_equals' => 'يجب أن يكون :attribute مطابقاً للتاريخ :date.',
    'date_format' => 'لا يتوافق :attribute مع الشكل :format.',
    'different' => 'يجب أن يكون الحقلان :attribute و :other مُختلفين.',
    'digits' => 'يجب أن يحتوي :attribute على :digits رقمًا/أرقام.',
    'digits_between' => 'يجب أن يحتوي :attribute بين :min و :max رقمًا/أرقام .',
    'dimensions' => 'الـ :attribute يحتوي على أبعاد صورة غير صالحة.',
    'distinct' => 'للحقل :attribute قيمة مُكرّرة.',
    'email' => 'يجب أن يكون :attribute عنوان بريد إلكتروني صحيح البُنية.',
    'exists' => 'القيمة المحددة :attribute غير موجودة.',
    'file' => 'الـ :attribute يجب أن يكون ملفا.',
    'filled' => ':attribute إجباري.',
    'gt' => [
        'numeric' => 'يجب أن تكون قيمة :attribute أكبر من :value.',
        'file' => 'يجب أن يكون حجم الملف :attribute أكبر من :value كيلوبايت.',
        'string' => 'يجب أن يكون طول النّص :attribute أكثر من :value حروفٍ/حرفًا.',
        'array' => 'يجب أن يحتوي :attribute على أكثر من :value عناصر/عنصر.',
    ],
    'gte' => [
        'numeric' => 'يجب أن تكون قيمة :attribute مساوية أو أكبر من :value.',
        'file' => 'يجب أن يكون حجم الملف :attribute على الأقل :value كيلوبايت.',
        'string' => 'يجب أن يكون طول النص :attribute على الأقل :value حروفٍ/حرفًا.',
        'array' => 'يجب أن يحتوي :attribute على الأقل على :value عُنصرًا/عناصر.',
    ],
    'image' => 'يجب أن يكون :attribute صورةً.',
    'in' => ':attribute غير موجود.',
    'in_array' => ':attribute غير موجود في :other.',
    'integer' => 'يجب أن يكون :attribute عددًا صحيحًا.',
    'ip' => 'يجب أن يكون :attribute عنوان IP صحيحًا.',
    'ipv4' => 'يجب أن يكون :attribute عنوان IPv4 صحيحًا.',
    'ipv6' => 'يجب أن يكون :attribute عنوان IPv6 صحيحًا.',
    'json' => 'يجب أن يكون :attribute نصآ من نوع JSON.',
    'lt' => [
        'numeric' => 'يجب أن تكون قيمة :attribute أصغر من :value.',
        'file' => 'يجب أن يكون حجم الملف :attribute أصغر من :value كيلوبايت.',
        'string' => 'يجب أن يكون طول النّص :attribute أقل من :value حروفٍ/حرفًا.',
        'array' => 'يجب أن يحتوي :attribute على أقل من :value عناصر/عنصر.',
    ],
    'lte' => [
        'numeric' => 'يجب أن تكون قيمة :attribute مساوية أو أصغر من :value.',
        'file' => 'يجب أن لا يتجاوز حجم الملف :attribute :value كيلوبايت.',
        'string' => 'يجب أن لا يتجاوز طول النّص :attribute :value حروفٍ/حرفًا.',
        'array' => 'يجب أن لا يحتوي :attribute على أكثر من :value عناصر/عنصر.',
    ],
    'max' => [
        'numeric' => 'يجب أن تكون قيمة :attribute مساوية أو أصغر من :max.',
        'file' => 'يجب أن لا يتجاوز حجم :attribute :max كيلوبايت.',
        'string' => 'يجب أن لا يتجاوز طول النّص :attribute :max حرفاً.',
        'array' => 'يجب أن لا يحتوي :attribute على أكثر من :max عناصر/عنصر.',
    ],
    'max_digits' => 'يجب ألا يحتوي :attribute على أكثر من :max رقم.',
    'mimes' => ':attribute يجب أن يكون ملفًا من نوع: :values.',
    'mimetypes' => 'يجب أن يكون ملفًا من نوع : :values.',
    'min' => [
        'numeric' => 'يجب أن تكون قيمة :attribute مساوية أو أكبر من :min.',
        'file' => 'يجب أن يكون حجم الملف :attribute على الأقل :min كيلوبايت.',
        'string' => 'يجب أن يكون طول النص :attribute على الأقل :min حروفٍ/حرفًا.',
        'array' => 'يجب أن يحتوي :attribute على الأقل على :min عُنصرًا/عناصر.',
    ],
    'min_digits' => 'يجب أن يحتوي :attribute على الأقل على :min رقم.',
    'missing' => 'يجب أن يكون حقل :attribute مفقودًا.',
    'missing_if' => 'يجب أن يكون حقل :attribute مفقودًا عندما يكون :other هو :value.',
    'missing_unless' => 'يجب أن يكون حقل :attribute مفقودًا إلا إذا كان :other هو :value.',
    'missing_with' => 'يجب أن يكون حقل :attribute مفقوداً عندما يكون حقل :values موجوداً',
    'missing_with_all' => 'يجب أن يكون حقل :attribute مفقودًا عندما تكون :values موجودة.',
    'multiple_of' => 'يجب أن يكون :attribute مضاعفًا لـ :value.',
    'not_in' => ':attribute موجود.',
    'not_regex' => 'صيغة :attribute غير صحيحة.',
    'numeric' => 'يجب على :attribute أن يكون رقمًا.',
    'password' => [
        'letters' => 'يجب أن يحتوي :attribute على الأقل على حرف واحد.',
        'mixed' => 'يجب أن يحتوي :attribute على الأقل على حرف كبير واحد وحرف صغير واحد.',
        'numbers' => 'يجب أن يحتوي :attribute على الأقل على رقم واحد.',
        'symbols' => 'يجب أن يحتوي :attribute على الأقل على رمز واحد.',
        'uncompromised' => 'لقد ظهر :attribute المقدم في تسريب بيانات. يرجى اختيار :attribute مختلف.',
    ],
    'present' => 'يجب تقديم :attribute.',
    'regex' => 'صيغة :attribute غير صحيحة.',
    'required' => ':attribute مطلوب.',
    'required_if' => ':attribute مطلوب في حال ما إذا كان :other يساوي :value.',
    'required_unless' => ':attribute مطلوب في حال ما لم يكن :other يساوي :values.',
    'required_with' => ':attribute مطلوب إذا توفّر :values.',
    'required_with_all' => ':attribute مطلوب إذا توفّر :values.',
    'required_without' => ':attribute مطلوب إذا لم يتوفّر :values.',
    'required_without_all' => ':attribute مطلوب إذا لم يتوفّر :values.',
    'required_array_keys' => 'يجب أن يحتوي حقل :attribute على مدخلات لـ: :values.',
    'required_if_accepted' => 'يجب أن يكون حقل :attribute مطلوبًا عندما يتم قبول :other.',
    'same' => 'يجب أن يتطابق :attribute مع :other.',
    'size' => [
        'numeric' => 'يجب أن تكون قيمة :attribute مساوية لـ :size.',
        'file' => 'يجب أن يكون حجم الملف :attribute :size كيلوبايت.',
        'string' => 'يجب أن يحتوي النص :attribute على :size حروفٍ/حرفًا بالضبط.',
        'array' => 'يجب أن يحتوي :attribute على :size عنصرٍ/عناصر بالضبط.',
    ],
    'starts_with' => 'يجب أن يبدأ :attribute بأحد القيم التالية: :values',
    'string' => 'يجب أن يكون :attribute نصًا.',
    'timezone' => 'يجب أن يكون :attribute نطاقًا زمنيًا صحيحًا.',
    'unique' => 'قيمة :attribute مُستخدمة من قبل.',
    'uploaded' => 'فشل في تحميل الـ :attribute.',
    'url' => 'صيغة الرابط :attribute غير صحيحة.',
    'uuid' => ':attribute يجب أن يكون بصيغة UUID سليمة.',
    'enum_value' => ':attribute ليست في القائمة',
    'imports' => [
        'name' => [
            'required' => 'توجد بيانات مفقودة، يجب أن يحتوي الملف على الأسماء والبريد الإلكتروني',
        ],
        'email' => [
            'required' => 'توجد بيانات مفقودة، يجب أن يحتوي الملف على الأسماء والبريد الإلكتروني',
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
        'name' => 'الاسم',
        'name_ar' => 'اسم الفعالية بالعربي',
        'name_en' => 'اسم الفعالية بالانجليزي',
        'full_name' => 'الاسم',
        'job_name' => 'اسم الوظيفة',
        'username' => 'اسم المُستخدم',
        'email' => 'البريد الإلكتروني',
        'password' => 'كلمة المرور',
        'password_confirmation' => 'تأكيد كلمة المرور',
        'city' => 'المدينة',
        'phone' => 'الهاتف',
        'mobile' => 'الجوال',
        'gender' => 'الجنس',
        'day' => 'اليوم',
        'month' => 'الشهر',
        'year' => 'السنة',
        'hour' => 'ساعة',
        'minute' => 'دقيقة',
        'second' => 'ثانية',
        'content' => 'المُحتوى',
        'description' => 'الوصف',
        'excerpt' => 'المُلخص',
        'date' => 'التاريخ',
        'time' => 'الوقت',
        'available' => 'مُتاح',
        'avatar' => 'الصورة الشخصية',
        'city_id' => 'المدينة',
        'current_password' => 'كلمة السر الحالية',
        'new_password' => 'كلمة السر الجديدة',
        'sort' => 'الترتيب',
        'check_in_type' => 'نوع الدخول',
        'start_at' => 'وقت البدء',
        'end_at' => 'وقت الانتهاء',
        'category_id' => 'تصنيف الفعالية',
        'country_code' => 'رمز الدولة',
        'picture' => 'الصورة',
        'description_ar' => 'الوصف بالعربي',
        'description_en' => 'الوصف بالانجليزي',
        'latitude' => 'خط العرض',
        'longitude' => 'خط الطول',
        'location' => 'الموقع',
        'logo' => 'الشعار',
        'banner' => 'اللافتة',
        'primary_color' => 'اللون الاساسي',
        'secondary_color' => 'اللون الثانوي',
        'company' => 'الشركة',
        'job' => 'الوظيفة',
        'bio' => 'النبذة',
        'social_accounts' => [
            '*' => [
                'name' => 'الحساب',
                'url' => 'الرابط',
            ],
        ],
        'title' => 'العنوان',
        'color' => 'اللون',
        'seats_number' => 'المقاعد',
        'otp' => 'رمز التحقق',
        'body' => 'المحتوى',
        'materials' => 'المواد',
        'materials.*.file' => 'الملف',
        'materials.*.title' => 'العنوان',
        'title_ar' => 'العنوان',
        'content_ar' => 'المحتوى',
        'file' => 'الملف',
        'event_ids' => 'قائمة الفعاليات',
        'event_ids.*' => 'رقم الفعالية',
        'is_joined' => 'حالة الانضمام',
        'order_by' => 'الترتيب',
        'per_page' => 'عدد السجلات',
        'subject' => 'الموضوع',
        'message' => 'الرسالة',
        'request_type' => 'نوع الطلب',
        'poll_type' => 'نوع الاستطلاع',
        'options' => 'الخيارات',
        'options.*' => 'العنوان',
        'duration' => 'المدة',
        'image' => 'الصورة',
        'first_name' => 'الاسم الأول',
        'last_name' => 'الاسم الأخير',
        'nationality_id' => 'الجنسية',
        'account_type' => 'نوع الحساب',
        'contact_email' => 'البريد الإلكتروني للتواصل',
        'establishment_date' => 'تاريخ الميلاد',
        'establishment' => 'منشأة',
        'authorization_form' => 'نموذج التفويض',
        'commercial_file' => 'الملف التجاري',
        'tax_file' => 'الملف الضريبي',
        'price' => 'السعر',
        'phone_country' => 'رمز الدولة',
        'additional_instructions' => 'المعلومات الإضافية',
        'delivery_unit' => 'وحدة قياس مدة التسليم',
        'delivery_time' => 'مدة التسليم',
        'subcategory_id' => 'تصنيف الفرعي',
        'main_poster' => 'الصورة الرئيسية',
        'new_key_words.*' => 'كلمة مفتاحية',
        'gallery' => 'معرض الخدمة',
        'video' => 'فيديو',
        'unit' => 'وحدة القياس',
        'upgrades.*.title' => 'عنوان الترقية',
        'upgrades.*.price' => 'سعر الترقية',
        'upgrades.*.delivery_unit' => 'وحدة القياس',
        'upgrades.*.delivery_time' => 'مدة تسليم',
        'authorization_form.*' => 'نموذج التفويض',
        'commercial_file.*' => 'السجل التجاري',
        'tax_file.*' => 'السجل الضريبي',
        'gallery.*' => 'صور المعرض',
        'old_key_words.*' => 'كلمة مفتاحية',
        'upgrades_edit.*.id' => 'رقم الترقية',
        'upgrades_edit.*.title' => 'عنوان الترقية',
        'upgrades_edit.*.price' => 'سعر الترقية',
        'upgrades_edit.*.delivery_unit' => 'وحدة القياس',
        'upgrades_edit.*.delivery_time' => 'مدة تسليم',
        'upgrades_delete.*' => 'رقم الترقية',
        'amount' => 'المبلغ',
        'account_number' => 'رقم الحساب',
        'service_id' => 'الرقم التعريفي للخدمة',
        'order_number' => 'رقم الطلب',
        'method_type' => 'طريقة الدفع',
        'reason' => 'السبب',
        'reasons' => 'الاسباب',
        'custom_reason' => 'سبب مخصص',
        'rate' => 'التقييم',
        'issue_types.*' => 'نوع المشكلة',
        'attachments.*' => 'المرفقات',
        'issue_types' => 'نوع المشكلة',
        'attachments' => 'المرفقات',
        'reasons' => 'الاسباب',
        'reasons.*' => 'سبب الحذف',
        'code' => 'رمز الكوبون',
        'discount_type' => 'نوع الخصم',
        'discount_value' => 'قيمة الخصم',
        'start_date' => 'تاريخ البداية',
        'end_date' => 'تاريخ النهاية',
        'global_usage_limit' => 'الحد العام للاستخدام',
        'has_usage_limit' => 'حدود الاستخدام',
        'per_user_usage_limit' => 'حد الفرد للاستخدام',
        'targeted_audience_type' => 'نوع الجمهور المستهدف',
        'providers' => 'مقدمو الخدمة',
        'providers.*' => 'مقدمو الخدمة',
        'services' => 'الخدمات',
        'services.*' => 'الخدمات',
        'customers' => 'طالبو الخدمة',
        'customers.*' => 'طالبو الخدمة',
        'categories' => 'التصنيفات الرئيسية',
        'categories.*' => 'التصنيفات الرئيسية',
        'subcategories' => 'التصنيف الفرعي',
        'subcategories.*' => 'التصنيف الفرعي',
        'collection' => 'المجموعة',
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
            'regex' => 'يجب أن يحتوي :attribute على حروف فقط.',
            'min' => 'يجب أن يكون طول :attribute على الأقل :min أحرف.',
            'max' => 'حقل :attribute يجب ألا يتجاوز :max حرفاً',
        ],
        'name_ar' => [
            'regex' => 'يجب أن يحتوي :attribute على حروف عربية فقط',
            'min' => 'يجب أن يكون طول :attribute على الأقل :min أحرف.',
            'max' => 'حقل :attribute يجب ألا يتجاوز :max حرفاً',
        ],
        'name_en' => [
            'regex' => 'يجب أن يحتوي :attribute على حروف إنجليزية فقط',
            'min' => 'يجب أن يكون طول :attribute على الأقل :min أحرف.',
            'max' => 'حقل :attribute يجب ألا يتجاوز :max حرفاً',
        ],
        'representative_mobile' => [
            'regex' => ':attribute يجب ان يبدا ب 5 ثم يتبع ب 8 ارقام فقط',
            'max' => 'يجب أن لا يتجاوز طول :attribute :max رقمًا',
        ],
        'password' => [
            'min' => 'يجب أن يكون طول :attribute على الأقل :min أحرف.',
        ],
        'current_password' => [
            'min' => 'يجب أن يكون طول :attribute على الأقل :min أحرف.',
        ],
        'new_password' => [
            'min' => 'يجب أن يكون طول :attribute على الأقل :min أحرف.',
        ],
        'username' => [
            'min' => 'يجب أن يكون طول :attribute على الأقل 3 أحرف.',
            'max' => 'يجب أن لا يتجاوز طول :attribute 20 حرفاً.',
        ],
        'avatar' => [
            'max' => 'يجب أن لا يتجاوز حجم :attribute 2 ميجابايت',
        ],
        'code' => [
            'unique' => 'الرمز موجود مسبقًا',
        ],
        'real_name' => [
            'min' => 'يجب أن يكون طول :attribute على الأقل 8 أحرف.',
            'max' => 'يجب أن لا يتجاوز طول :attribute 27 حرفاً.',
        ],
        'city_id' => [
            'prohibited' => 'لا يمكنك اختيار مدينة وأنت غير مقيم',
            'exists' => 'القيمة المختارة للمدينة غير موجودة',
            'integer' => 'القيمة المختارة للمدينة غير موجودة',
            'required' => 'حقل المدينة مطلوب',
        ],
        'image' => [
            'required' => 'الصورة مطلوبة',
            'file' => 'الصورة يجب أن تكون صورة',
            'max' => 'يجب أن لا يتجاوز حجم الصورة 3 ميجا بايت',
        ],
        'phone' => [
            'regex' => 'يجب أن يحتوي :attribute على أرقام فقط',
            'digits_between' => 'يجب أن يكون رقم :attribute بين 8 و 15 رقمًا',
            'phone' => 'يجب أن يكون رقم :attribute صالحًا لرمز الدولة.',
            'required_without' => ':attribute مطلوب.',
        ],
        'email' => [
            'email' => 'البريد الإلكتروني غير صحيح',
            'unique' => 'هذا :attribute موجود بالفعل',
            'required_without' => ':attribute مطلوب.',
        ],
        'company' => [
            'required' => 'حقل :attribute مطلوب',
            'min' => 'حقل :attribute يجب ألا يقل عن :min أحرف',
            'max' => 'حقل :attribute يجب ألا يتجاوز :max حرفاً',
        ],
        'job' => [
            'required' => 'حقل :attribute مطلوب',
            'min' => 'حقل :attribute يجب ألا يقل عن :min أحرف',
            'max' => 'حقل :attribute يجب ألا يتجاوز :max حرفاً',
        ],
        'bio' => [
            'required' => 'حقل :attribute مطلوب',
            'min' => 'حقل :attribute يجب ألا يقل عن :min أحرف',
            'max' => 'حقل :attribute يجب ألا يتجاوز :max حرفاً',
        ],
        'social_accounts' => [
            '*' => [
                'name' => [
                    'in' => 'اسم :attribute المختار غير موجود',
                ],
                'url' => [
                    'url' => 'صيغة الرابط غير صحيحة',
                ],
            ],
        ],
        'picture' => [
            'max' => [
                'file' => 'يجب أن لا يتجاوز حجم :attribute 2 ميجابايت',
            ],
        ],
        'location' => [
            'max' => 'حقل :attribute يجب ألا يتجاوز :max حرفاً',
            'min' => 'يجب أن يكون طول :attribute على الأقل :min أحرف.',
        ],
        'description' => [
            'max' => 'حقل :attribute يجب ألا يتجاوز :max حرفاً',
            'min' => 'يجب أن يكون طول :attribute على الأقل :min أحرف.',
        ],
        'start_at' => [
            'before' => 'يجب على :attribute أن يكون أصغر من :date.',
        ],
        'end_at' => [
            'after' => ':attribute يجب أن يكون وقتًا لاحقًا ل:date',
        ],
        'otp' => [
            'digits' => ':attribute يجب أن يكون مكوناً من 4 أرقام',
        ],
        'title' => [
            'min' => 'يجب أن يكون طول :attribute على الأقل :min أحرف.',
            'max' => 'حقل :attribute يجب ألا يتجاوز :max حرفاً',
        ],
        'body' => [
            'min' => 'يجب أن يكون طول :attribute على الأقل :min أحرف.',
            'max' => 'حقل :attribute يجب ألا يتجاوز :max حرفاً',
        ],
        'materials' => [
            '*' => [
                'file' => [
                    'max' => ':attribute يجب أن لا يتجاوز 4 ميجا بايت',
                    'mimes' => 'يجب أن يكون :attribute من نوع : :values.',
                ],
                'title' => [
                    'distinct' => 'يجب ألا تحتوي المواد على  عناوين متكررة',
                ],
            ],
        ],
        'file' => [
            'max' => ':attribute يجب أن لا يتجاوز 4 ميجا بايت',
            'mimes' => 'يجب أن يكون :attribute من نوع : :values.',
        ],
        'array' => [
            'unique' => 'يجب ألا تحتوي :attribute على  عناوين متكررة',
        ],
        'logo' => [
            'max' => [
                'file' => 'حقل الشعار يجب ألا يتجاوز 1 ميجا بايت',
            ],
        ],
        'banner' => [
            'max' => [
                'file' => 'حقل اللافتة يجب ألا يتجاوز 3 ميجا بايت',
            ],
        ],

        'ar' => [
            'regex' => 'ﻻ يجب ان يحتوي حقل :attribute على احرف غير عربية',
        ],
        'en' => [
            'regex' => 'ﻻ يجب ان يحتوي حقل :attribute على احرف غير انجليزية',
        ],

        'establishment_date' => [
            'required_if' => ':attribute مطلوب عندما يكون نوع الحساب يساوي منشأه',
        ],

        'nationality_id' => [
            'required' => 'حقل :attribute مطلوب.',
            'exists' => ':attribute المحددة غير صحيحة.',
            'integer' => 'يجب أن يكون :attribute رقمًا صحيحًا.',
        ],

        'authorization_form' => [
            'required_if' => ':attribute مطلوب عندما يكون نوع الحساب يساوي منشأه',
        ],

        'commercial_file' => [
            'required_if' => ':attribute مطلوب عندما يكون نوع الحساب يساوي منشأه',
        ],

        'tax_file' => [
            'required_if' => ':attribute مطلوب عندما يكون نوع الحساب يساوي منشأه',
        ],
        'price' => [
            'min' => 'أقل :attribute مسموح به هو 5, يرجى إدخال :attribute 5 أو أكثر',
        ],

        'new_skills.*' => [
            'min' => 'يجب ألا يقل طول المهارة عن حرفين.',
            'max' => 'يجب ألا يتجاوز طول المهارة :max حرفاً.',
            'string' => 'يجب أن تكون المهارة نصًا.',
        ],

        'old_skills.*' => [
            'exists' => '.المهارة القديمة المحددة غير موجودة',
        ],
        'new_skills' => [
            'required_without_all' => 'يجب إدخال المهارات الجديدة إذا لم تكن هناك مهارات قديمة',
        ],
        'old_skills' => [
            'required_without_all' => 'يجب إدخال المهارات القديمة إذا لم تكن هناك مهارات جديدة',
        ],
        'first_name' => [
            'min' => 'يجب ألا يقل طول الاسم الأول عن حرفين',
        ],
        'last_name' => [
            'min' => 'يجب ألا يقل طول الاسم الأخير عن حرفين',
        ],
        'password_confirmation' => [
            'same' => 'حقل التأكيد غير مُطابق للحقل :other.',
        ],
        'title' => [
            'regex' => '.يجب ألا يحتوي :attribute على أحرف أو رموز',
            'min' => 'يجب ألا يقل طول :attribute عن :min أحرف',
            'max' => 'يجب ألا يزيد طول :attribute عن :max حرف',
        ],
        'additional_instructions' => [
            'min' => 'يجب ألا يقل طول :attribute عن حرفين',
            'max' => 'يجب ألا يتجاوز طول :attribute 500 حرف',
        ],
        'delivery_unit' => [
            'in' => 'وحدة القياس هذه غير موجودة',
        ],
        'delivery_time' => [
            'required' => ':attribute مطلوبة',
            'min' => 'يجب ألا يقل وقت التسليم عن :min.',
        ],
        'new_key_words.*' => [
            'max' => 'يجب ألا يتجاوز كل :attribute :max حرفًا.',
        ],
        'subcategory_id' => [
            'required' => 'ال:attribute مطلوب.',
            'exists' => 'القيمة المختارة لل:attribute غير موجودة.',
            'integer' => 'يجب أن يكون :attribute عددًا صحيحًا.',
        ],
        'main_poster' => [
            'required' => ':attribute مطلوبة.',
            'mimes' => ':attribute يجب أن تكون ملفاً من نوع jpg، jpeg، png، gif.',
            'max' => 'يجب ألا يتجاوز حجم :attribute 2 ميغابايت.',
        ],
        'gallery' => [
            'required' => 'يجب رفع صورة واحدة ع الأقل من :attribute',
            'max' => 'يجب أن لا يحتوي معرض الخدمة على أكثر من 3 صور',
        ],
        'gallery.*' => [
            'mimes' => ':attribute يجب أن تكون ملفاً من نوع : jpg، jpeg، png، gif.',
            'max' => 'يجب ألا يتجاوز حجم :attribute 2 ميغابايت.',
        ],
        'video' => [
            'mimes' => ':attribute الخدمة يجب أن يكون ملفاً من نوع mp4',
            'max' => 'يجب ألا يتجاوز حجم :attribute 10 ميغابايت.',
        ],
        'upgrades.*' => [
            'title' => [
                'required' => 'حقل :attribute مطلوب',
                'min' => 'يجب ألا يقل :attribute عن :min أحرف',
                'max' => 'يجب ألا يزيد :attribute عن :max حرف',
            ],
            'price' => [
                'required' => 'حقل :attribute مطلوب',
            ],
            'delivery_unit' => [
                'required' => ':attribute لمدة تسليم الترقية مطلوبة',
                'in' => ':attribute هذه غير موجودة',
            ],
            'delivery_time' => [
                'required' => ':attribute الترقية مطلوبة',
                'min' => ':attribute الترقية يجب ألا تقل عن :min',
                'integer' => ':attribute الترقية يجب أن تكون عدداً صحيحاً',
            ],
        ],
        'skills' => [
            'required' => 'المهارة مطلوبة.',
            'min' => 'يجب أن يكون طول :attribute على الأقل حرفين.',
            'max' => 'يجب ألا يتجاوز طول المهارة :max حرفاً',
        ],
        'authorization_form.*' => [
            'max' => 'يجب ألا يتجاوز حجم :attribute 2 ميغابايت.',
        ],
        'commercial_file.*' => [
            'max' => 'يجب ألا يتجاوز حجم :attribute 2 ميغابايت.',
        ],
        'tax_file.*' => [
            'max' => 'يجب ألا يتجاوز حجم ملف :attribute 2 ميغابايت.',
        ],
        'upgrades_edit.*' => [
            'id' => [
                'required' => 'حقل :attribute مطلوب',
            ],
            'title' => [
                'required' => 'حقل :attribute مطلوب',
                'min' => 'يجب ألا يقل :attribute عن :min أحرف',
                'max' => 'يجب ألا يزيد :attribute عن :max حرف',
            ],
            'price' => [
                'required' => 'حقل :attribute مطلوب',
            ],
            'delivery_unit' => [
                'required' => ':attribute لمدة تسليم الترقية مطلوبة',
                'in' => ':attribute هذه غير موجودة',
            ],
            'delivery_time' => [
                'required' => ':attribute الترقية مطلوبة',
                'integer' => ':attribute الترقية يجب أن تكون عدداً صحيحاً',
            ],
        ],
        'reasons.*' => [
            'exists' => 'القيمة المحددة ل:attribute غير موجودة.',
        ],
        'collection' => [
            'required' => 'حقل :attribute مطلوب.',
            'in' => ':attribute المحددة غير صحيحة',
        ],
    ],
];

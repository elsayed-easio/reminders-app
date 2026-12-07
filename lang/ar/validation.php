<?php

return [
    'required' => 'حقل :attribute مطلوب.',
    'email' => 'يجب أن يكون :attribute بريدًا إلكترونيًا صحيحًا.',
    'unique' => ':attribute مستخدم من قبل.',
    'confirmed' => 'تأكيد :attribute غير مطابق.',
    'date' => ':attribute ليس تاريخًا صحيحًا.',
    'integer' => 'يجب أن يكون :attribute عددًا صحيحًا.',
    'in' => 'قيمة :attribute غير صالحة.',
    'string' => 'يجب أن يكون :attribute نصًا.',
    'min' => ['string' => 'يجب ألا يقل طول :attribute عن :min أحرف.', 'numeric' => 'يجب ألا تقل قيمة :attribute عن :min.'],
    'max' => ['string' => 'يجب ألا يزيد طول :attribute على :max حرفًا.', 'numeric' => 'يجب ألا تزيد قيمة :attribute على :max.'],

    'attributes' => [
        'name' => 'الاسم',
        'email' => 'البريد الإلكتروني',
        'password' => 'كلمة المرور',
        'title' => 'العنوان',
        'type' => 'النوع',
        'remind_at' => 'موعد التذكير',
        'before_minutes' => 'مدة التنبيه',
        'notes' => 'الملاحظات',
    ],
];

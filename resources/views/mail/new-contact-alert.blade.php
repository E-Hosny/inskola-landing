<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>طلب تواصل جديد</title>
</head>
<body style="margin:0;padding:24px;background:#f3f7f5;font-family:Tahoma,Arial,sans-serif;color:#14302a;line-height:1.7;">
    <div style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:16px;padding:24px;border:1px solid #d7e4e0;">
        <h1 style="margin:0 0 8px;font-size:20px;color:#0f7669;">طلب تواصل جديد — إنسكولا</h1>
        <p style="margin:0 0 20px;color:#5b6b66;">وصل طلب حجز أو استفسار من الموقع. التفاصيل أدناه:</p>
        <table style="width:100%;border-collapse:collapse;font-size:15px;">
            <tr>
                <td style="padding:8px 0;color:#5b6b66;width:140px;">الاسم</td>
                <td style="padding:8px 0;font-weight:700;">{{ $displayName }}</td>
            </tr>
            <tr>
                <td style="padding:8px 0;color:#5b6b66;">رقم الجوال</td>
                <td style="padding:8px 0;font-weight:700;direction:ltr;text-align:right;">{{ $displayPhone }}</td>
            </tr>
            <tr>
                <td style="padding:8px 0;color:#5b6b66;">الصف</td>
                <td style="padding:8px 0;font-weight:700;">{{ $displayGrade }}</td>
            </tr>
            <tr>
                <td style="padding:8px 0;color:#5b6b66;">المادة</td>
                <td style="padding:8px 0;font-weight:700;">{{ $displaySubject }}</td>
            </tr>
            <tr>
                <td style="padding:8px 0;color:#5b6b66;">رابط الدخول الأول</td>
                <td style="padding:8px 0;direction:ltr;text-align:right;word-break:break-all;">{{ $displaySource }}</td>
            </tr>
            <tr>
                <td style="padding:8px 0;color:#5b6b66;">صفحة النموذج</td>
                <td style="padding:8px 0;direction:ltr;text-align:right;word-break:break-all;">{{ $displayFormPage }}</td>
            </tr>
            <tr>
                <td style="padding:8px 0;color:#5b6b66;">وقت الطلب</td>
                <td style="padding:8px 0;">{{ $displayCreated }}</td>
            </tr>
        </table>
        <p style="margin:24px 0 0;">
            <a href="{{ $adminUrl }}" style="display:inline-block;background:#18b596;color:#ffffff;text-decoration:none;font-weight:700;padding:12px 20px;border-radius:999px;">فتح صفحة الطلبات</a>
        </p>
        <p style="margin:16px 0 0;font-size:13px;color:#5b6b66;direction:ltr;text-align:right;">{{ $adminUrl }}</p>
    </div>
</body>
</html>

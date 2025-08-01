@component('mail::message')
# مرحبًا!

<img src="{{ asset('storage/يختمون لون جديد.png') }}" alt="صورة توضيحية" style="width: 100%; max-width: 400px; margin-bottom: 20px;">
كود التحقق الخاص بك هو:

@component('mail::panel')
<span style="font-size: 28px; font-weight: bold; color: #28a745;">{{ $otp }}</span>
@endcomponent

ستنتهي صلاحية هذا الكود خلال **10 دقائق**.

إذا لم تطلب إعادة تعيين كلمة المرور، يمكنك تجاهل هذه الرسالة.

شكرًا لك،<br>
**إدارة يختمون**
@endcomponent

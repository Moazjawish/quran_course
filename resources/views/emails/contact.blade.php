@component('mail::message')
# Contact Message

**Name:** {{ $name }}
**Email:** {{ $email }}
**Subject:** {{ $subjectText }}

---

**Message:**

{{ $body }}
@endcomponent

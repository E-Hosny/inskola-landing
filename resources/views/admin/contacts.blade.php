@php
    $locale = app()->getLocale();
    $isRTL = $locale === 'ar';
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $isRTL ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $isRTL ? 'لوحة التحكم - الطلبات' : 'Admin Dashboard - Contacts' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #18b596;
            --primary-dark: #149479;
            --text-dark: #2c3e50;
            --text-light: #6c757d;
            --bg-light: #f8f9fa;
            --white: #ffffff;
            --border-color: #e0e0e0;
            --danger: #dc3545;
            --warning: #f59e0b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: {{ $isRTL ? "'Cairo', 'Segoe UI', sans-serif" : "'Poppins', 'Segoe UI', sans-serif" }};
            background: var(--bg-light);
            color: var(--text-dark);
            line-height: 1.6;
        }

        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        .admin-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: var(--white);
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 12px rgba(24, 181, 150, 0.2);
        }

        .admin-header h1 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .admin-header p {
            opacity: 0.9;
            font-size: 0.95rem;
        }

        .admin-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .back-link {
            display: inline-block;
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .back-link:hover {
            color: var(--primary-dark);
            transform: translateX({{ $isRTL ? '5px' : '-5px' }});
        }

        .logout-button {
            background: rgba(220, 53, 69, 0.1);
            color: var(--danger);
            border: 2px solid var(--danger);
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: inherit;
            font-size: 0.9rem;
        }

        .logout-button:hover {
            background: var(--danger);
            color: var(--white);
        }

        .alert-success {
            background: rgba(24, 181, 150, 0.12);
            color: var(--primary-dark);
            border: 1px solid rgba(24, 181, 150, 0.25);
            padding: 0.85rem 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .stats-row {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .stat-card {
            background: var(--white);
            border-radius: 10px;
            padding: 1rem 1.2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            min-width: 140px;
        }

        .stat-card strong {
            display: block;
            font-size: 1.4rem;
            color: var(--primary-color);
        }

        .stat-card span {
            font-size: 0.85rem;
            color: var(--text-light);
        }

        .contacts-table {
            background: var(--white);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: var(--bg-light);
        }

        th {
            padding: 0.9rem 0.75rem;
            text-align: {{ $isRTL ? 'right' : 'left' }};
            font-weight: 700;
            color: var(--text-dark);
            font-size: 0.85rem;
            border-bottom: 2px solid var(--border-color);
            white-space: nowrap;
        }

        td {
            padding: 0.9rem 0.75rem;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.88rem;
            vertical-align: top;
        }

        tbody tr:hover {
            background: #fafbfc;
        }

        tbody tr.row-marked {
            background: rgba(24, 181, 150, 0.04);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .message-cell {
            max-width: 220px;
            word-break: break-word;
        }

        .badge {
            display: inline-block;
            padding: 0.3rem 0.75rem;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-new {
            background: rgba(245, 158, 11, 0.12);
            color: #b45309;
        }

        .badge-marked {
            background: rgba(24, 181, 150, 0.12);
            color: var(--primary-dark);
        }

        .note-form {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            min-width: 200px;
        }

        .note-form textarea {
            width: 100%;
            min-height: 70px;
            padding: 0.55rem 0.65rem;
            border: 1.5px solid var(--border-color);
            border-radius: 8px;
            font-family: inherit;
            font-size: 0.85rem;
            resize: vertical;
            background: var(--bg-light);
        }

        .note-form textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            background: var(--white);
        }

        .mark-label {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text-dark);
            cursor: pointer;
            user-select: none;
        }

        .mark-label input {
            width: 16px;
            height: 16px;
            accent-color: var(--primary-color);
        }

        .form-actions {
            display: flex;
            gap: 0.45rem;
            flex-wrap: wrap;
        }

        .btn-save {
            background: var(--primary-color);
            color: var(--white);
            border: none;
            padding: 0.45rem 0.85rem;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.8rem;
            cursor: pointer;
            font-family: inherit;
        }

        .btn-save:hover {
            background: var(--primary-dark);
        }

        .btn-delete {
            background: rgba(220, 53, 69, 0.08);
            color: var(--danger);
            border: 1.5px solid rgba(220, 53, 69, 0.35);
            padding: 0.45rem 0.85rem;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.8rem;
            cursor: pointer;
            font-family: inherit;
        }

        .btn-delete:hover {
            background: var(--danger);
            color: var(--white);
            border-color: var(--danger);
        }

        .visit-source {
            min-width: 170px;
            max-width: 260px;
            font-size: 0.85rem;
        }

        .visit-source .vs-main {
            font-weight: 700;
            word-break: break-word;
        }

        .visit-source .vs-sub {
            color: var(--text-light);
            font-size: 0.8rem;
            word-break: break-word;
        }

        .badge-ad {
            background: rgba(66, 133, 244, 0.12);
            color: #1a56b0;
            margin-top: 0.25rem;
            margin-inline-end: 0.25rem;
        }

        .visit-source details {
            margin-top: 0.35rem;
        }

        .visit-source summary {
            cursor: pointer;
            color: var(--primary-dark);
            font-size: 0.78rem;
            font-weight: 600;
        }

        .visit-source dl {
            margin-top: 0.3rem;
            font-size: 0.76rem;
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 0.1rem 0.5rem;
        }

        .visit-source dt {
            font-weight: 700;
            white-space: nowrap;
        }

        .visit-source dd {
            word-break: break-all;
            direction: ltr;
            text-align: left;
        }

        .pagination-wrap {
            padding: 1rem 1.2rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem 1rem;
            border-top: 1px solid var(--border-color);
            background: var(--white);
        }

        .pagination-summary {
            color: var(--text-light);
            font-size: 0.88rem;
            font-weight: 600;
        }

        .pagination-wrap nav {
            display: flex;
            gap: 0.4rem;
            flex-wrap: wrap;
        }

        .pagination-wrap nav a,
        .pagination-wrap nav span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 38px;
            height: 38px;
            padding: 0 0.75rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.85rem;
            border: 1px solid rgba(24, 181, 150, 0.18);
            background: var(--white);
            color: var(--text-dark);
        }

        .pagination-wrap nav .active span,
        .pagination-wrap nav a:hover {
            background: var(--primary-color);
            color: var(--white);
            border-color: var(--primary-color);
        }

        .pagination-wrap nav span[aria-disabled="true"] {
            opacity: 0.45;
            cursor: default;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--text-light);
        }

        .empty-state-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        @media (max-width: 992px) {
            .admin-container {
                padding: 1rem;
            }

            .contacts-table {
                overflow-x: auto;
            }

            table {
                min-width: 1400px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-actions">
            <a href="{{ route('home') }}" class="back-link">
                {{ $isRTL ? '← العودة للصفحة الرئيسية' : '← Back to Home' }}
            </a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    {{ $isRTL ? 'تسجيل الخروج' : 'Logout' }}
                </button>
            </form>
        </div>

        <div style="display:flex;gap:0.6rem;margin-bottom:1rem;flex-wrap:wrap;">
            <a href="{{ route('admin.contacts') }}" style="text-decoration:none;padding:0.55rem 1rem;border-radius:999px;font-weight:700;font-size:0.85rem;background:var(--primary-color);color:#fff;">{{ $isRTL ? 'الطلبات' : 'Contacts' }}</a>
            <a href="{{ route('admin.articles.index') }}" style="text-decoration:none;padding:0.55rem 1rem;border-radius:999px;font-weight:700;font-size:0.85rem;background:rgba(24,181,150,0.08);color:var(--primary-dark);border:1px solid rgba(24,181,150,0.18);">{{ $isRTL ? 'المقالات' : 'Articles' }}</a>
        </div>

        <div class="admin-header">
            <h1>{{ $isRTL ? 'لوحة التحكم - الطلبات' : 'Admin Dashboard - Contacts' }}</h1>
            <p>{{ $isRTL ? 'عرض وإدارة جميع طلبات التواصل' : 'View and manage all contact requests' }}</p>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="stats-row">
            <div class="stat-card">
                <strong>{{ $stats['total'] }}</strong>
                <span>{{ $isRTL ? 'إجمالي الرسائل' : 'Total Messages' }}</span>
            </div>
            <div class="stat-card">
                <strong>{{ $stats['unmarked'] }}</strong>
                <span>{{ $isRTL ? 'غير معلّمة' : 'Unmarked' }}</span>
            </div>
            <div class="stat-card">
                <strong>{{ $stats['marked'] }}</strong>
                <span>{{ $isRTL ? 'معلّمة' : 'Marked' }}</span>
            </div>
        </div>

        <div class="contacts-table">
            @if($contacts->total() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>{{ $isRTL ? '#' : '#' }}</th>
                            <th>{{ $isRTL ? 'الحالة' : 'Status' }}</th>
                            <th>{{ $isRTL ? 'الاسم' : 'Name' }}</th>
                            <th>{{ $isRTL ? 'رقم الجوال' : 'Phone' }}</th>
                            <th>{{ $isRTL ? 'الصف' : 'Grade' }}</th>
                            <th>{{ $isRTL ? 'المادة' : 'Subject' }}</th>
                            <th>{{ $isRTL ? 'الرسالة' : 'Message' }}</th>
                            <th>{{ $isRTL ? 'مصدر الزيارة' : 'Visit source' }}</th>
                            <th>{{ $isRTL ? 'صفحة المصدر (رابط الدخول الأول)' : 'Source (first landing URL)' }}</th>
                            <th>{{ $isRTL ? 'التاريخ' : 'Date' }}</th>
                            <th>{{ $isRTL ? 'الملاحظة والإجراءات' : 'Note & Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contacts as $index => $contact)
                            <tr class="{{ $contact->is_marked ? 'row-marked' : '' }}">
                                {{-- Numbering continues across pages: newest = total. --}}
                                <td>{{ $contacts->total() - ($contacts->firstItem() - 1) - $index }}</td>
                                <td>
                                    @if($contact->is_marked)
                                        <span class="badge badge-marked">{{ $isRTL ? 'معلّمة' : 'Marked' }}</span>
                                    @else
                                        <span class="badge badge-new">{{ $isRTL ? 'جديدة' : 'New' }}</span>
                                    @endif
                                </td>
                                <td>{{ $contact->name ?: ($isRTL ? 'غير محدد' : 'Not specified') }}</td>
                                <td dir="ltr" style="text-align: {{ $isRTL ? 'right' : 'left' }};">
                                    {{ $contact->phone ?: ($isRTL ? 'غير محدد' : 'Not specified') }}
                                </td>
                                <td>{{ $contact->grade ? (config('contact.grades.' . $contact->grade . '.' . $locale) ?? $contact->grade) : '—' }}</td>
                                <td>{{ $contact->subject ? (config('contact.subjects.' . $contact->subject . '.' . $locale) ?? $contact->subject) : '—' }}</td>
                                <td class="message-cell">{{ $contact->message ?: ($isRTL ? 'لا توجد رسالة' : 'No message') }}</td>
                                <td class="visit-source">
                                    @if(! $contact->hasVisitSource())
                                        —
                                    @else
                                        @php
                                            $vsUtm = array_filter([
                                                'utm_source' => $contact->utm_source,
                                                'utm_medium' => $contact->utm_medium,
                                                'utm_campaign' => $contact->utm_campaign,
                                            ], fn ($v) => filled($v));
                                            $vsAds = $contact->adClickLabels();
                                            $vsHost = $contact->referrerHost();
                                        @endphp
                                        @if($contact->utm_source)
                                            <div class="vs-main" dir="ltr" style="text-align: {{ $isRTL ? 'right' : 'left' }};">{{ $contact->utm_source }}</div>
                                        @endif
                                        @if(isset($vsUtm['utm_medium']) || isset($vsUtm['utm_campaign']))
                                            <div class="vs-sub" dir="ltr" style="text-align: {{ $isRTL ? 'right' : 'left' }};">{{ implode(' / ', array_filter([$contact->utm_medium, $contact->utm_campaign], fn ($v) => filled($v))) }}</div>
                                        @elseif(! $contact->utm_source && $vsUtm !== [])
                                            <div class="vs-main" dir="ltr">{{ implode(' / ', $vsUtm) }}</div>
                                        @endif
                                        @foreach($vsAds as $vsAd)
                                            <span class="badge badge-ad">{{ $vsAd }}</span>
                                        @endforeach
                                        @if($vsHost)
                                            <div class="{{ $vsUtm === [] && $vsAds === [] ? 'vs-main' : 'vs-sub' }}" title="{{ $contact->referrer }}">
                                                {{ $isRTL ? 'من:' : 'From:' }} <span dir="ltr">{{ $vsHost }}</span>
                                            </div>
                                        @elseif($vsUtm === [] && $vsAds === [])
                                            <div class="vs-main">{{ $isRTL ? 'مباشر (direct)' : 'Direct' }}</div>
                                        @endif
                                        <details>
                                            <summary>{{ $isRTL ? 'التفاصيل' : 'Details' }}</summary>
                                            <dl>
                                                @foreach(['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid', 'ttclid', 'referrer'] as $vsKey)
                                                    <dt dir="ltr">{{ $vsKey }}</dt>
                                                    <dd>{{ filled($contact->{$vsKey}) ? $contact->{$vsKey} : '—' }}</dd>
                                                @endforeach
                                            </dl>
                                        </details>
                                    @endif
                                </td>
                                <td class="message-cell" dir="ltr" style="text-align: {{ $isRTL ? 'right' : 'left' }}; word-break: break-all; min-width: 220px;">
                                    @if($contact->form_page)
                                        <div><strong>{{ $isRTL ? 'النموذج في:' : 'Form on:' }}</strong> {{ $contact->form_page }}</div>
                                    @endif
                                    <div>{{ $contact->source_page ?: '—' }}</div>
                                </td>
                                <td>{{ $contact->created_at->format('Y-m-d H:i') }}</td>
                                <td>
                                    <form class="note-form" method="POST" action="{{ route('admin.contacts.update', $contact) }}">
                                        @csrf
                                        @method('PATCH')
                                        <textarea name="admin_note" placeholder="{{ $isRTL ? 'أضف ملاحظة...' : 'Add a note...' }}">{{ old('admin_note', $contact->admin_note) }}</textarea>
                                        <label class="mark-label">
                                            <input type="checkbox" name="is_marked" value="1" {{ $contact->is_marked ? 'checked' : '' }}>
                                            <span>{{ $isRTL ? 'تعليم الرسالة كمُعالجة' : 'Mark as handled' }}</span>
                                        </label>
                                        <div class="form-actions">
                                            <button type="submit" class="btn-save">{{ $isRTL ? 'حفظ' : 'Save' }}</button>
                                        </div>
                                    </form>
                                    <form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}" style="margin-top: 0.5rem;" onsubmit="return confirm('{{ $isRTL ? 'هل أنت متأكد من حذف هذه الرسالة؟' : 'Are you sure you want to delete this message?' }}');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete">{{ $isRTL ? 'حذف' : 'Delete' }}</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="pagination-wrap">
                    <p class="pagination-summary">
                        @if($isRTL)
                            عرض {{ $contacts->firstItem() ?? 0 }} إلى {{ $contacts->lastItem() ?? 0 }} من أصل {{ $contacts->total() }}
                        @else
                            Showing {{ $contacts->firstItem() ?? 0 }} to {{ $contacts->lastItem() ?? 0 }} of {{ $contacts->total() }}
                        @endif
                    </p>
                    {{ $contacts->onEachSide(1)->links('pagination.simple') }}
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">📭</div>
                    <h3>{{ $isRTL ? 'لا توجد طلبات' : 'No Contacts' }}</h3>
                    <p>{{ $isRTL ? 'لم يتم إرسال أي طلبات بعد' : 'No contact requests yet' }}</p>
                </div>
            @endif
        </div>
    </div>
</body>
</html>

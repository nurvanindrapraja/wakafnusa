<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $tpl['title'] }}</title>
    <style>
        @page { margin: 13mm 17mm 13mm 20mm; }
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 9pt;
            color: #0f172a;
            line-height: 1.38;
        }
        .doc-title-wrap {
            text-align: center;
            margin: 0 0 12px 0;
        }
        .doc-title {
            display: inline-block;
            font-size: 11pt;
            font-weight: bold;
            color: #0f172a;
            letter-spacing: 0.25px;
            border-bottom: 1.5px solid #0f172a;
            padding-bottom: 2px;
        }
        .recipient {
            text-align: left;
            margin: 0 0 9px 0;
            line-height: 1.4;
        }
        .recipient div {
            margin: 0;
        }
        .salutation {
            text-align: left;
            margin: 0 0 6px 0;
        }
        p.prose {
            margin: 0 0 6px 0;
            text-align: justify;
        }
        .section-heading {
            font-size: 9pt;
            font-weight: bold;
            color: #0f172a;
            margin: 9px 0 4px 0;
            text-transform: uppercase;
            letter-spacing: 0.2px;
        }
        table.fields {
            width: 100%;
            border-collapse: collapse;
            margin: 0 0 6px 0;
        }
        table.fields td {
            padding: 1.6px 3px;
            vertical-align: top;
            font-size: 8.9pt;
            line-height: 1.35;
        }
        table.fields td.lbl {
            width: 33%;
            font-weight: bold;
        }
        table.fields td.sep {
            width: 3%;
            text-align: center;
            font-weight: bold;
        }
        table.fields td.val {
            width: 64%;
        }
        ol.req-list {
            margin: 2px 0 8px 0;
            padding-left: 20px;
        }
        ol.req-list li {
            margin-bottom: 2px;
            text-align: justify;
            line-height: 1.36;
            padding-left: 2px;
        }
        .sig-block {
            margin-top: 12px;
            page-break-inside: avoid;
        }
        table.sigs {
            width: 100%;
            border-collapse: collapse;
        }
        table.sigs td {
            text-align: center;
            vertical-align: top;
            padding: 2px 8px;
            font-size: 8.9pt;
        }
        .sig-date {
            height: 16px;
            margin-bottom: 2px;
        }
        .sig-role {
            font-weight: bold;
            white-space: pre-line;
            line-height: 1.35;
        }
        .sig-space-cell {
            height: 46px;
            vertical-align: middle !important;
            font-size: 8pt;
            font-style: italic;
            color: #64748b;
        }
        .sig-name {
            font-weight: bold;
            text-decoration: underline;
            white-space: pre-line;
        }
    </style>
</head>
<body>
    <div class="doc-title-wrap">
        <span class="doc-title">{{ $tpl['title'] }}</span>
    </div>

    @if(!empty($tpl['recipient_lines']))
        <div class="recipient">
            @foreach($tpl['recipient_lines'] as $line)
                <div>{{ $line }}</div>
            @endforeach
        </div>
    @endif

    @if(!empty($tpl['salutation']))
        <div class="salutation">{{ $tpl['salutation'] }}</div>
    @endif

    @foreach($tpl['paragraphs_before'] as $p)
        <p class="prose">{{ $p }}</p>
    @endforeach

    @if(!empty($tpl['fields']))
        <table class="fields">
            @foreach($tpl['fields'] as [$label, $value])
                <tr>
                    <td class="lbl">{{ $label }}</td>
                    <td class="sep">:</td>
                    <td class="val">{{ $value }}</td>
                </tr>
            @endforeach
        </table>
    @endif

    @if(!empty($tpl['middle_heading']))
        <div class="section-heading">{{ $tpl['middle_heading'] }}</div>
    @endif

    @if(!empty($tpl['fields_2']))
        <table class="fields">
            @foreach($tpl['fields_2'] as [$label, $value])
                <tr>
                    <td class="lbl">{{ $label }}</td>
                    <td class="sep">:</td>
                    <td class="val">{{ $value }}</td>
                </tr>
            @endforeach
        </table>
    @endif

    @if(!empty($tpl['paragraphs_after']))
        @foreach($tpl['paragraphs_after'] as $p)
            <p class="prose">{{ $p }}</p>
        @endforeach
    @endif

    @if(!empty($tpl['list_heading']))
        <p class="prose" style="margin-bottom: 3px;">{{ $tpl['list_heading'] }}</p>
    @endif

    @if(!empty($tpl['list_items']))
        <ol class="req-list">
            @foreach($tpl['list_items'] as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ol>
    @endif

    @if(!empty($tpl['closing_paragraphs']))
        @foreach($tpl['closing_paragraphs'] as $p)
            <p class="prose">{{ $p }}</p>
        @endforeach
    @endif

    @if(!empty($tpl['signatures']))
        <div class="sig-block">
            <table class="sigs">
                @if(count($tpl['signatures']) === 1)
                    @php $sig = $tpl['signatures'][0]; @endphp
                    <tr>
                        <td style="width: 52%;"></td>
                        <td style="width: 48%;">
                            <div class="sig-date">.........................., .................... 20....</div>
                            <div class="sig-role">{{ $sig['role'] }}</div>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td class="sig-space-cell">{{ !empty($sig['note']) ? '[' . $sig['note'] . ']' : '' }}</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td class="sig-name">( {{ $sig['name'] }} )</td>
                    </tr>
                @else
                    @php $colW = floor(100 / count($tpl['signatures'])); @endphp
                    <tr>
                        @foreach($tpl['signatures'] as $sig)
                            <td style="width: {{ $colW }}%;">
                                <div class="sig-date">{{ !empty($sig['show_date']) ? '.........................., .................... 20....' : '' }}</div>
                                <div class="sig-role">{{ $sig['role'] }}</div>
                            </td>
                        @endforeach
                    </tr>
                    <tr>
                        @foreach($tpl['signatures'] as $sig)
                            <td class="sig-space-cell">{{ !empty($sig['note']) ? '[' . $sig['note'] . ']' : '' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        @foreach($tpl['signatures'] as $sig)
                            <td class="sig-name">( {{ $sig['name'] }} )</td>
                        @endforeach
                    </tr>
                @endif
            </table>
        </div>
    @endif
</body>
</html>

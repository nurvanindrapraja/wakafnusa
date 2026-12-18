<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $tpl['title'] }}</title>
    <style>
        @page { margin: 20mm 20mm 20mm 24mm; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10.5pt; color: #1e293b; line-height: 1.5; }
        .doc-title { text-align: center; font-size: 13pt; font-weight: bold; color: #0f172a; margin: 0 0 18px 0; }
        p { margin: 0 0 10px 0; text-align: justify; white-space: pre-line; }
        .section-heading { font-size: 10.5pt; font-weight: bold; color: #0f172a; margin: 14px 0 8px 0; text-transform: uppercase; }
        table.fields { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        table.fields td { padding: 3px 4px; vertical-align: top; font-size: 10pt; }
        table.fields td.lbl { width: 35%; font-weight: bold; }
        table.fields td.sep { width: 3%; text-align: center; font-weight: bold; }
        table.sigs { width: 100%; border-collapse: collapse; margin-top: 24px; }
        table.sigs td { text-align: center; vertical-align: top; padding: 6px; font-size: 10pt; }
        .sig-role { font-weight: bold; white-space: pre-line; margin-top: 4px; }
        .sig-space { height: 56px; display: block; padding-top: 20px; font-size: 8.5pt; font-style: italic; color: #64748b; }
        .sig-name { font-weight: bold; white-space: pre-line; }
    </style>
</head>
<body>
    <div class="doc-title">{{ $tpl['title'] }}</div>

    @foreach($tpl['paragraphs_before'] as $p)
        <p>{{ $p }}</p>
    @endforeach

    @if(!empty($tpl['fields']))
        <table class="fields">
            @foreach($tpl['fields'] as [$label, $value])
                <tr>
                    <td class="lbl">{{ $label }}</td>
                    <td class="sep">:</td>
                    <td>{{ $value }}</td>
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
                    <td>{{ $value }}</td>
                </tr>
            @endforeach
        </table>
    @endif

    @foreach($tpl['paragraphs_after'] as $p)
        <p>{{ $p }}</p>
    @endforeach

    @if(!empty($tpl['signatures']))
        <table class="sigs">
            <tr>
                @foreach($tpl['signatures'] as $sig)
                    <td style="width: {{ floor(100 / count($tpl['signatures'])) }}%;">
                        <div>.........................., .................... 20....</div>
                        <div class="sig-role">{{ $sig['role'] }}</div>
                        <div class="sig-space">{{ !empty($sig['note']) ? '[' . $sig['note'] . ']' : '' }}</div>
                        <div class="sig-name">( {{ $sig['name'] }} )</div>
                    </td>
                @endforeach
            </tr>
        </table>
    @endif
</body>
</html>

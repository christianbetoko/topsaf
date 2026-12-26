@props(['rows' => []])
{{-- « Libellé : valeur » ; les valeurs vides sont ignorées --}}
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:18px 0; border-top:1px solid #d7e2f0;">
    @foreach (array_filter($rows, 'filled') as $label => $value)
        <tr><td width="36%" valign="top" style="width:36%; padding:11px 12px 11px 0; border-bottom:1px solid #d7e2f0; font-size:15px; color:#56647e;">{{ $label }}</td><td style="padding:11px 0; border-bottom:1px solid #d7e2f0; font-size:15px; font-weight:bold; color:#0a1f44;">{{ $value }}</td></tr>
    @endforeach
</table>

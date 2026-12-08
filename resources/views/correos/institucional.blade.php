<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $titulo }}</title>
</head>
<body style="margin:0;padding:0;background-color:#edf1f5;font-family:Arial,Helvetica,sans-serif;color:#243746;-webkit-text-size-adjust:100%;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" bgcolor="#edf1f5" style="width:100%;background-color:#edf1f5;">
<tr><td align="center" style="padding:24px 12px;">
<!--[if mso]><table role="presentation" width="600" align="center"><tr><td><![endif]-->
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" bgcolor="#ffffff" style="width:100%;max-width:600px;background-color:#ffffff;border:1px solid #dce5ed;border-radius:12px;overflow:hidden;">
<tr><td align="center" bgcolor="#0F2742" style="padding:30px 20px;background-color:#0F2742;color:#ffffff;">
<table role="presentation" align="center" cellspacing="0" cellpadding="0" border="0"><tr><td align="center" bgcolor="#117779" width="48" height="48" style="width:48px;height:48px;background-color:#117779;border-radius:10px;font-size:26px;font-weight:bold;color:#ffffff;">D</td></tr></table>
<p style="font-size:24px;font-weight:bold;line-height:1.3;margin:14px 0 6px;color:#ffffff;">Defensoría del Pueblo</p>
<p style="font-size:11px;letter-spacing:1px;line-height:1.5;color:#e7c77e;margin:0;">TUS DERECHOS, NUESTRA PRIORIDAD</p>
</td></tr>
<tr><td height="4" bgcolor="#D4A853" style="height:4px;background-color:#D4A853;font-size:1px;line-height:1px;">&nbsp;</td></tr>
<tr><td style="padding:32px 24px;font-size:16px;line-height:1.65;">
<p style="margin:0 0 8px;text-align:center;font-size:12px;letter-spacing:1px;color:#117779;font-weight:bold;">{{ $etiqueta }}</p>
<h1 style="margin:0 0 28px;text-align:center;color:#0F2742;font-size:27px;line-height:1.25;">{{ $titulo }}</h1>
<p style="margin:0 0 16px;font-weight:bold;color:#0F2742;">{{ $saludo }}</p>
@foreach ($parrafos as $parrafo)
<p style="margin:0 0 16px;">{{ $parrafo }}</p>
@endforeach
@if (!empty($enlace) && !empty($accion))
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:24px 0;"><tr><td align="center" bgcolor="#117779" style="background-color:#117779;border-radius:8px;mso-padding-alt:15px 20px;">
<a href="{{ $enlace }}" style="display:block;padding:15px 20px;font-size:16px;font-weight:bold;text-align:center;text-decoration:none;color:#ffffff;border-radius:8px;">{{ $accion }}</a>
</td></tr></table>
@endif
@if (!empty($aviso))
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:20px 0;"><tr><td bgcolor="#fff6e5" style="background-color:#fff6e5;border-left:4px solid #D4A853;padding:12px 15px;font-size:14px;line-height:1.6;color:#6b4c14;"><strong>Importante:</strong> {{ $aviso }}</td></tr></table>
@endif
@if (!empty($nota))
<p style="border-top:1px solid #e2e8f0;padding-top:18px;margin:24px 0 16px;color:#526575;font-size:14px;line-height:1.6;">{{ $nota }}</p>
@endif
@if (!empty($enlace) && !empty($accion))
<p style="font-size:12px;line-height:1.6;color:#526575;margin:18px 0;">Si el botón no funciona, copia este enlace en tu navegador:</p>
<p style="font-size:12px;line-height:1.6;margin:0 0 20px;word-break:break-all;overflow-wrap:anywhere;"><a href="{{ $enlace }}" style="color:#117779;word-break:break-all;">{{ $enlace }}</a></p>
@endif
<p style="margin:20px 0 0;">Cordialmente,<br><strong style="color:#0F2742;">Equipo de atención ciudadana</strong></p>
</td></tr>
<tr><td align="center" bgcolor="#0F2742" style="padding:22px 18px;background-color:#0F2742;color:#ffffff;">
<p style="font-size:15px;font-weight:bold;margin:0 0 7px;color:#ffffff;">Defensoría del Pueblo</p>
<p style="font-size:12px;line-height:1.6;margin:0;color:#dbe7ee;">Portal de atención ciudadana · Proyecto académico</p>
<p style="font-size:12px;line-height:1.6;margin:7px 0 0;color:#dbe7ee;">Este mensaje se ha generado automáticamente.</p>
</td></tr>
</table>
<!--[if mso]></td></tr></table><![endif]-->
</td></tr></table>
</body>
</html>

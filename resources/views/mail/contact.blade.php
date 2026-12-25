<!DOCTYPE html>
<html lang="lv">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light dark">
  <meta name="supported-color-schemes" content="light dark">
  <title>Jauna ziņa no yvettaphoto.com</title>
  <style>
    @media (prefers-color-scheme: dark) {
      .page { background: #1c1b1b !important }
      .ink { color: #f4f2f2 !important }
      .slate { color: #aaa6a6 !important }
      .line { border-color: #454141 !important }
    }
  </style>
</head>
{{-- Mail programs only follow inline styles and tables reliably. No images, because many programs block them. --}}
<body class="page" style="margin: 0; padding: 0; background: #ffffff">
  <div style="display: none; max-height: 0; overflow: hidden">{{ Str::limit(Str::squish($body), 140) }}</div>
  <table role="presentation" class="page" width="100%" cellpadding="0" cellspacing="0" style="background: #ffffff; font-family: Montserrat, 'Helvetica Neue', Helvetica, Arial, sans-serif">
    <tr>
      <td align="center" style="padding: 40px 24px 56px">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width: 560px; text-align: left">
          <tr>
            <td class="slate" style="padding-bottom: 40px; font-size: 14px; line-height: 20px; color: #6b6768">Jauna ziņa no yvettaphoto.com</td>
          </tr>
          <tr>
            <td>
              <h1 class="ink" style="margin: 0; font-size: 30px; line-height: 38px; font-weight: 300; color: #231f20; word-break: break-word">{{ $name }}</h1>
              <p style="margin: 8px 0 0; font-size: 16px; line-height: 24px; word-break: break-word"><a href="mailto:{{ $email }}" class="ink" style="color: #231f20; text-decoration: underline">{{ $email }}</a></p>
            </td>
          </tr>
          <tr>
            <td style="padding: 32px 0">
              <div class="line ink" style="border-top: 1px solid #d9d6d6; border-bottom: 1px solid #d9d6d6; padding: 32px 0; font-size: 17px; line-height: 28px; color: #231f20; word-break: break-word">{!! nl2br(e($body)) !!}</div>
            </td>
          </tr>
          <tr>
            <td class="slate" style="font-size: 14px; line-height: 22px; color: #6b6768">Lai atbildētu, spied savā e-pastā “Atbildēt”. Vēstule aizies tieši uz {{ $email }}.</td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>

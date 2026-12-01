<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yeni mesaj</title>
</head>
<body style="font-family: sans-serif; line-height: 1.6; color: #334155; max-width: 560px; margin: 0 auto; padding: 24px;">
    <h2 style="color: #0f172a;">Yeni mesaj aldınız</h2>
    <p><strong>{{ $sender->name }}</strong> size bir mesaj gönderdi:</p>
    <blockquote style="border-left: 4px solid #0d9488; padding: 12px 16px; margin: 16px 0; background: #f1f5f9; border-radius: 0 8px 8px 0;">
        {{ Str::limit($messageBody, 200) }}
    </blockquote>
    <p>Konuşmayı görüntülemek için aşağıdaki bağlantıya tıklayın:</p>
    <p>
        <a href="{{ route('messages.show', $conversation) }}" style="display: inline-block; padding: 12px 24px; background: #0f172a; color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">Mesajı Görüntüle</a>
    </p>
    <p style="font-size: 12px; color: #64748b; margin-top: 24px;">Bilet Takas – Etkinlik biletlerini güvenle al ve sat.</p>
</body>
</html>

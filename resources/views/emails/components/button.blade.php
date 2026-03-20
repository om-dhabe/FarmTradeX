@props(['url', 'text'])

<table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
    <tr>
        <td align="center" style="padding: 20px 0;">
            <a href="{{ $url }}" class="email-button" style="display: inline-block; padding: 14px 32px; background-color: #10B981; color: #ffffff !important; text-decoration: none; border-radius: 6px; font-weight: 600;">
                {{ $text }}
            </a>
        </td>
    </tr>
</table>

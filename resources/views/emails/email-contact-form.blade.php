<!DOCTYPE html>
<html lang="bg">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>Ново запитване | ЮКОН ООД</title>

    <style>
        @media only screen and (max-width: 620px) {
            .email-container {
                width: 100% !important;
            }

            .email-wrapper {
                padding: 20px 12px !important;
            }

            .email-content {
                padding: 25px 20px !important;
            }

            .email-title {
                font-size: 24px !important;
            }
        }
    </style>
</head>

<body style="margin: 0; padding: 0; background-color: #FAF7F1; font-family: Arial, Helvetica, sans-serif;">

    <table width="100%" border="0" cellspacing="0" cellpadding="0"
        role="presentation" style="background-color: #FAF7F1;">

        <tr>

            <td align="center" class="email-wrapper" style="padding: 40px 20px;">

                <table width="600" border="0" cellspacing="0" cellpadding="0"
                    role="presentation" class="email-container"
                    style="width: 100%; max-width: 600px; background-color: #FFFFFF;
                    border: 1px solid #E1D7C8; border-radius: 12px; overflow: hidden;">

                    <!-- Header -->
                    <tr>

                        <td align="center"
                            style="padding: 25px; background-color: #242B2D;">

                            <h2 style="margin: 0; color: #FFFFFF; font-size: 24px; font-weight: 700;">
                                ЮКОН ООД
                            </h2>

                            <p style="margin: 8px 0 0; color: #F3E9D6; font-size: 13px;">
                                Производство на кашони и опаковки от велпапе
                            </p>

                        </td>

                    </tr>

                    <!-- Accent Line -->
                    <tr>
                        <td style="height: 4px; background-color: #C49A57; font-size: 0; line-height: 0;">
                            &nbsp;
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>

                        <td class="email-content" style="padding: 35px;">

                            <h1 class="email-title"
                                style="margin: 0 0 15px; color: #242B2D; font-size: 28px; line-height: 36px;">
                                Имате ново запитване!
                            </h1>

                            <p style="margin: 0 0 25px; color: #535353; font-size: 15px; line-height: 24px;">
                                Получихте ново съобщение чрез контактната форма
                                на уебсайта на ЮКОН ООД.
                            </p>

                            <!-- Contact Details -->
                            <table width="100%" border="0" cellspacing="0" cellpadding="0"
                                role="presentation"
                                style="background-color: #F7F0E5; border-radius: 8px; margin-bottom: 25px;">

                                <tr>

                                    <td style="padding: 20px;">

                                        <h3 style="margin: 0 0 15px; color: #242B2D; font-size: 18px;">
                                            Данни за контакт
                                        </h3>

                                        <!-- Name -->
                                        <p style="margin: 0 0 15px; color: #535353; font-size: 15px; line-height: 24px;">

                                            <strong style="color: #242B2D;">
                                                Име:
                                            </strong>

                                            {{ $contact['name'] }}

                                        </p>

                                        <!-- Phone -->
                                        <p style="margin: 0; color: #535353; font-size: 15px; line-height: 24px;">

                                            <strong style="color: #242B2D;">
                                                Телефон:
                                            </strong>

                                            <a href="tel:{{ $contact['phone'] }}"
                                                style="color: #8B6547; font-weight: 700; text-decoration: underline;">
                                                {{ $contact['phone'] }}
                                            </a>

                                        </p>

                                    </td>

                                </tr>

                            </table>

                            <!-- Message -->
                            <table width="100%" border="0" cellspacing="0" cellpadding="0"
                                role="presentation"
                                style="background-color: #FAF7F1; border: 1px solid #E1D7C8; border-radius: 8px;">

                                <tr>

                                    <td style="padding: 20px;">

                                        <h3 style="margin: 0 0 15px; color: #242B2D; font-size: 18px;">
                                            Съобщение
                                        </h3>

                                        <p style="margin: 0; color: #535353; font-size: 15px;
                                            line-height: 26px; white-space: pre-wrap; overflow-wrap: anywhere;">{{ $contact['message'] }}</p>

                                    </td>

                                </tr>

                            </table>

                            <p style="margin: 25px 0 0; color: #7B7D78; font-size: 13px; line-height: 21px;">
                                Моля, свържете се с клиента на посочения телефонен номер.
                            </p>

                        </td>

                    </tr>

                    <!-- Footer -->
                    <tr>

                        <td align="center"
                            style="padding: 20px; background-color: #242B2D;">

                            <p style="margin: 0 0 8px; color: #FFFFFF; font-size: 14px; font-weight: 700;">
                                ЮКОН ООД
                            </p>

                            <p style="margin: 0; color: #F3E9D6; font-size: 12px; line-height: 20px;">
                                Това съобщение е изпратено автоматично
                                чрез контактната форма на уебсайта.
                            </p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

    </table>

</body>

</html>

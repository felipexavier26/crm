<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Bem-vindo(a)!</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f3f4f6; color: #1f2937;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding: 40px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                    
                    <!-- Cabeçalho -->
                    <tr>
                        <td style="background-color: #2563eb; padding: 24px;">
                            <h1 style="color: #ffffff; font-size: 28px; font-weight: 700; margin: 0;">Bem-vindo(a)!</h1>
                        </td>
                    </tr>

                    <!-- Corpo -->
                    <tr>
                        <td style="padding: 32px;">
                            <p style="font-size: 16px; margin-bottom: 16px;">
                                Olá, <strong>{{ $colaborador->name }}</strong> 👋
                            </p>
                            <p style="font-size: 16px; margin-bottom: 16px;">
                                Seja muito bem-vindo(a) à <strong>Minha Empresa</strong>!
                            </p>
                            <p style="font-size: 16px; margin-bottom: 16px;">
                                Estamos muito felizes em ter você no time e esperamos que essa nova jornada seja incrível.
                            </p>
                            <p style="font-size: 16px; margin-bottom: 24px;">
                                Conte conosco para o que precisar. 🚀
                            </p>

                            <div style="border-top: 1px solid #e5e7eb; margin-bottom: 24px;"></div>

                            {{-- <p style="font-size: 14px; margin-bottom: 8px;">
                                <strong>Email cadastrado:</strong> {{ $colaborador->email }}
                            </p>
                            <p style="font-size: 14px;">
                                <strong>Telefone:</strong> {{ $colaborador->phone }}
                            </p> --}}
                        </td>
                    </tr>

                    <!-- Rodapé -->
                    <tr>
                        <td style="background-color: #f9fafb; padding: 16px; text-align: center; font-size: 12px; color: #6b7280;">
                            © 2025 Minha Empresa - Todos os direitos reservados.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
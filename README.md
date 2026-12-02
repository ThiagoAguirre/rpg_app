# ManiaDiceRpg

CakePHP 5 + PostgreSQL. Site em inglês por padrão, com português e espanhol.

## Rodando o projeto

Pré-requisitos: PHP 8.2+ com `pdo_pgsql`, `intl`, `mbstring`; Composer; Docker Desktop **aberto**.

```powershell
composer install
docker compose up -d
bin/cake migrations migrate
bin/cake server -p 8765
```

Abra http://localhost:8765 → redireciona para `/en`.

`config/.env` já existe (copiado de `config/.env.example`) com o banco do Docker:
`maniadice` / `secret`, bancos `maniadice` e `maniadice_test`.

## Rotas

| URL | Controller | Login |
| --- | --- | --- |
| `/` | `LandingPage::redirectToLanguage` → `/en` (ou último idioma usado) | não |
| `/{lang}` | `LandingPage::index` | não |
| `/{lang}/login` | `Users::login` | não |
| `/{lang}/logout` | `Users::logout` | — |
| `/{lang}/register` | `Users::register` | não |
| `/{lang}/forgot-password` | `Users::forgotPassword` | não |
| `/{lang}/reset-password/{token}` | `Users::resetPassword` | não |
| `/{lang}/auth/{google\|github\|discord}` | `Users::socialLogin` | não |
| `/auth/{provider}/callback` | `Users::socialCallback` (sem idioma, URL fixa para o OAuth) | não |
| `/{lang}/home` | `Home::index` | **sim** |

`{lang}` = `en`, `pt` ou `es`. Qualquer outro valor → 404.

## i18n

- Textos com `__()`; traduções em `resources/locales/{pt_BR,es_ES,en_US}/default.po`.
- `App\Middleware\LocaleMiddleware` define o idioma a partir do prefixo da URL e guarda na sessão.
- Para adicionar um idioma: `src/I18n/Languages.php` (LOCALES e LABELS) + nova pasta em `resources/locales`.
- Atualizar o catálogo depois de criar textos novos:
  `bin/cake i18n extract --paths src,templates --output resources/locales --extract-core no`

## Login social (Google, GitHub, Discord)

Preencha no `config/.env` (reinicie o servidor depois):

```
GOOGLE_CLIENT_ID / GOOGLE_CLIENT_SECRET     https://console.cloud.google.com/apis/credentials
GITHUB_CLIENT_ID / GITHUB_CLIENT_SECRET     https://github.com/settings/developers
DISCORD_CLIENT_ID / DISCORD_CLIENT_SECRET   https://discord.com/developers/applications
```

URLs de callback para cadastrar em cada provedor:

```
http://localhost:8765/auth/google/callback
http://localhost:8765/auth/github/callback
http://localhost:8765/auth/discord/callback
```

Sem credenciais o botão aparece, mas mostra "Login with X is not available yet".
Regras: se o ID social já existe → entra; se o e-mail já existe → vincula a conta; senão cria usuário (sem senha).
Só e-mails verificados pelo provedor são aceitos.

## Esqueci a senha (e-mail)

Em desenvolvimento nenhum e-mail sai de verdade: o transporte `debug` grava o e-mail em `logs/debug.log`,
e com `DEBUG=true` o link de redefinição aparece também como aviso `[DEV]` na tela.
Para enviar de verdade, troque `EMAIL_TRANSPORT_DEFAULT_URL` por um SMTP, ex.:
`smtp://usuario:senha@smtp.seuprovedor.com:587?tls=true`.

O token vale 1 hora e só o hash SHA-256 fica salvo no banco.

## Testes

```powershell
vendor/bin/phpunit
```

Usam o banco `maniadice_test` (criado pelo `docker/postgres/init.sql` na primeira subida do container).

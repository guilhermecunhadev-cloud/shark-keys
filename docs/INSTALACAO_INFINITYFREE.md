# 🚀 Guia de Instalação - InfinityFree

## 📋 Pré-requisitos

1. **Conta no InfinityFree** - https://infinityfree.net
2. **Credenciais do Mercado Pago** - Public Key e Access Token
3. **Arquivos do projeto** - Todos os arquivos do site

## 🔧 Passo a Passo

### 1. Criar Conta no InfinityFree

1. Acesse https://infinityfree.net
2. Clique em "Sign Up"
3. Preencha os dados
4. Confirme o email

### 2. Criar Site

1. No painel do InfinityFree, clique em "Create New Account"
2. Escolha um subdomínio (ex: `meusite`)
3. Seu site será: `https://meusite.infinityfreeapp.com`

### 3. Configurar Banco de Dados

1. No painel, vá em "MySQL Databases"
2. Crie um novo banco (ex: `u123456789_sitepro`)
3. Anote: nome do banco, usuário, senha

### 4. Fazer Upload dos Arquivos

1. No painel, vá em "File Manager"
2. Navegue para a pasta `htdocs`
3. Faça upload de todos os arquivos do projeto
4. **IMPORTANTE:** Mantenha a estrutura de pastas

### 5. Executar Instalação

1. Acesse: `https://meusite.infinityfreeapp.com/install_infinityfree.php`
2. Preencha o formulário com:
   - **Subdomínio:** `meusite`
   - **Dados do banco** MySQL
   - **Credenciais** do Mercado Pago
   - **Senha** do email (configure no painel primeiro)

### 6. Configurar Email (Opcional)

1. No painel do InfinityFree, vá em "Email Accounts"
2. Crie um email (ex: `noreply@meusite.infinityfreeapp.com`)
3. Use a senha no formulário de instalação

### 7. Configurar Webhook do Mercado Pago

1. Acesse o painel do Mercado Pago
2. Vá em "Webhooks"
3. URL: `https://meusite.infinityfreeapp.com/webhook/mercadopago.php`
4. Eventos: Marque "payment"

## ✅ Verificação

Após a instalação:

1. **Site funcionando:** `https://meusite.infinityfreeapp.com`
2. **Admin funcionando:** `https://meusite.infinityfreeapp.com/admin/`
3. **Teste de compra:** Faça uma compra de teste

## 🔧 Configurações Avançadas

### SSL/HTTPS
- ✅ **Automático** no InfinityFree
- ✅ **Redirecionamento** HTTP → HTTPS configurado

### Performance
- ✅ **GZIP** habilitado
- ✅ **Cache** de assets configurado
- ✅ **Headers** de segurança

### Segurança
- ✅ **Arquivos sensíveis** protegidos
- ✅ **Headers** de segurança
- ✅ **Validação** de entrada

## 🆘 Suporte

Se houver problemas:

1. **Verifique** os logs de erro no painel
2. **Confirme** as credenciais do banco
3. **Teste** a conexão MySQL
4. **Verifique** as permissões dos arquivos

## 📞 Contato

- **Discord:** https://discord.gg/9PedcZMnZq
- **Email:** suporte@meusite.infinityfreeapp.com

---

**🎉 Parabéns! Seu site está online!**

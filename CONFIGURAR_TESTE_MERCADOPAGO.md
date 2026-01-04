# 🧪 Configurar Contas de Teste Mercado Pago

## 📋 **Status Atual:**
- ✅ Sistema funcionando
- ✅ Integração Mercado Pago OK
- ⚠️ **Problema:** Credenciais de teste incorretas

## 🔧 **Solução: Usar suas contas de teste**

### **1. Obter Credenciais de Teste Corretas**

No painel do Mercado Pago que você está vendo:

1. **Vá em "Suas integrações"** (não nas contas de teste)
2. **Procure por "Aplicações"** ou "Integrações"
3. **Encontre sua aplicação** (ou crie uma nova)
4. **Copie as credenciais:**
   - **Public Key** (começa com `TEST-` para sandbox)
   - **Access Token** (começa com `TEST-` para sandbox)

### **2. Atualizar Configurações**

Edite o arquivo `config/app.php`:

```php
'mercadopago' => [
    'public_key' => 'TEST-SUA_PUBLIC_KEY_AQUI',        // ← Cole aqui (começa com TEST-)
    'access_token' => 'TEST-SEU_ACCESS_TOKEN_AQUI',     // ← Cole aqui (começa com TEST-)
    'mode' => 'sandbox',                                // ← Mantenha sandbox para teste
    'webhook_url' => 'https://7keys.gamer.gd/webhook/mercadopago.php',
    'success_url' => 'https://7keys.gamer.gd/pages/success.php',
    'failure_url' => 'https://7keys.gamer.gd/pages/failure.php',
    'pending_url' => 'https://7keys.gamer.gd/pages/pending.php'
],
```

### **3. Testar com Cartão de Teste**

Use estes dados para testar:

**Cartão de Teste:**
- **Número:** 4111 1111 1111 1111
- **CVV:** 123
- **Vencimento:** Qualquer data futura (ex: 12/25)
- **Nome:** Qualquer nome
- **CPF:** 123.456.789-00

### **4. Testar PIX**

Para PIX, use as contas de teste que você tem:

**Comprador (Buyer):**
- **User ID:** 2903456115
- **Username:** TESTUSER5197...
- **Password:** FDBRKIvvho

**Vendedor (Seller):**
- **User ID:** 2903456113
- **Username:** TESTUSER4564...
- **Password:** staSHe2HIL

## 🧪 **Como Testar:**

1. **Atualize as credenciais** no `config/app.php`
2. **Acesse `test-pix.php`** para testar
3. **Faça uma compra** com cartão de teste
4. **Teste PIX** usando as contas de teste

## ⚠️ **Importante:**

### **Credenciais de Teste vs Produção:**
- **TEST-** = Sandbox (teste) ← **Use estas para desenvolvimento**
- **APP_USR-** = Produção (real) ← **Use estas para vender de verdade**

### **Modo Sandbox:**
- ✅ **Permite testar** sem dinheiro real
- ✅ **Usa cartões de teste**
- ✅ **Simula pagamentos** PIX
- ❌ **Não processa** dinheiro real

## 🎯 **Próximos Passos:**

1. **Obtenha as credenciais TEST-** do painel
2. **Atualize o `config/app.php`**
3. **Teste com cartão de teste**
4. **Quando estiver pronto, mude para produção**

## 📞 **Precisa de Ajuda?**

- **Mercado Pago:** Central de ajuda na sua conta
- **Discord:** https://discord.gg/9PedcZMnZq

---

**🎉 Com as credenciais corretas, seu sistema funcionará perfeitamente!**

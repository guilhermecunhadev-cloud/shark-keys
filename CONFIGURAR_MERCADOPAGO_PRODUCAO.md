# 🚀 Configurar Mercado Pago para Produção

## ✅ **Status Atual:**
- Sistema funcionando corretamente
- Integração com Mercado Pago OK
- **Problema:** Credenciais são de teste (sandbox)

## 🔧 **Para usar em produção:**

### **1. Obter Credenciais de Produção**

1. **Acesse sua conta Mercado Pago:**
   - https://www.mercadopago.com.br/developers

2. **Vá em "Suas integrações"**

3. **Crie uma nova aplicação:**
   - Nome: "7keys Store"
   - Descrição: "Loja de keys Steam"
   - Categoria: "E-commerce"

4. **Obtenha as credenciais:**
   - **Public Key** (começa com `APP_USR-`)
   - **Access Token** (começa com `APP_USR-`)

### **2. Atualizar Configurações**

Edite o arquivo `config/app.php`:

```php
'mercadopago' => [
    'public_key' => 'SUA_PUBLIC_KEY_AQUI',        // ← Cole aqui
    'access_token' => 'SEU_ACCESS_TOKEN_AQUI',     // ← Cole aqui
    'mode' => 'production',                        // ← Mude para production
    'webhook_url' => 'https://7keys.gamer.gd/webhook/mercadopago.php',
    'success_url' => 'https://7keys.gamer.gd/pages/success.php',
    'failure_url' => 'https://7keys.gamer.gd/pages/failure.php',
    'pending_url' => 'https://7keys.gamer.gd/pages/pending.php'
],
```

### **3. Configurar Webhook**

1. **No painel do Mercado Pago:**
   - Vá em "Webhooks"
   - URL: `https://7keys.gamer.gd/webhook/mercadopago.php`
   - Eventos: Marque "payment"

### **4. Testar em Produção**

1. **Faça uma compra real** com valor baixo (ex: R$ 1,00)
2. **Use seu cartão real** para testar
3. **Verifique se o webhook** está funcionando
4. **Confirme se o produto** foi entregue

## ⚠️ **Importante:**

### **Credenciais de Teste vs Produção:**
- **TEST-** = Sandbox (teste)
- **APP_USR-** = Produção (real)

### **Valores de Teste:**
- **Cartão de teste:** 4111 1111 1111 1111
- **CVV:** 123
- **Vencimento:** Qualquer data futura

### **Valores Reais:**
- Use seu cartão real
- Pagamentos reais serão processados
- Dinheiro real será transferido

## 🎯 **Próximos Passos:**

1. **Obtenha as credenciais de produção**
2. **Atualize o `config/app.php`**
3. **Configure o webhook**
4. **Teste com valor baixo**
5. **Monitore as vendas**

## 📞 **Suporte:**

- **Mercado Pago:** Central de ajuda na sua conta
- **Discord:** https://discord.gg/9PedcZMnZq

---

**🎉 Parabéns! Seu sistema de pagamento está funcionando perfeitamente!**






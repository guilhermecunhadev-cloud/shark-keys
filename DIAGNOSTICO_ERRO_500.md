# 🔍 Diagnóstico de Erro HTTP 500

## Passos para identificar o problema:

### 1. Acesse o arquivo de diagnóstico
Acesse no navegador:
```
https://7keys.ct.ws/test.php
```

Este arquivo vai mostrar exatamente qual é o problema.

### 2. Verificações comuns:

#### A) Problema de conexão com banco de dados
- Verifique se as credenciais em `config/app.php` estão corretas
- Verifique se o banco de dados existe no InfinityFree
- Verifique se o usuário tem permissão para acessar o banco

#### B) Tabelas não criadas
Execute o script de migração:
```
https://7keys.ct.ws/migrate.php
```

#### C) Problema com HTTPS
O InfinityFree pode ter problemas com redirects HTTPS. 
Se o `test.php` mostrar erro relacionado a header, tente acessar:
```
https://7keys.ct.ws/index_safe.php
```

### 3. Verificar logs de erro

No painel do InfinityFree:
1. Acesse o **File Manager**
2. Procure por arquivos `.log` ou `error_log`
3. Ou verifique os logs no painel de controle

### 4. Problemas comuns no InfinityFree:

#### Problema 1: Versão do PHP
- Verifique se está usando PHP 8.0 ou superior
- No painel do InfinityFree, vá em **Select PHP Version**

#### Problema 2: Permissões de arquivos
- Certifique-se de que os arquivos têm permissão 644
- Diretórios devem ter permissão 755

#### Problema 3: .htaccess
- O InfinityFree pode ter limitações com algumas diretivas do .htaccess
- Tente renomear temporariamente o `.htaccess` para `.htaccess.bak` e veja se o site carrega

#### Problema 4: Limite de memória
- O InfinityFree tem limites de memória PHP
- Verifique se não há loops infinitos ou queries muito pesadas

### 5. Teste passo a passo:

1. **Teste básico PHP:**
   Crie um arquivo `info.php` com:
   ```php
   <?php phpinfo(); ?>
   ```
   Acesse e veja se o PHP está funcionando.

2. **Teste de conexão:**
   O arquivo `test.php` já faz isso automaticamente.

3. **Teste sem banco:**
   Acesse `index_safe.php` para ver se o problema é nas queries.

### 6. Soluções rápidas:

#### Solução 1: Ativar modo debug temporariamente
Edite `config/app.php` e mude:
```php
'debug' => true
```

#### Solução 2: Verificar estrutura do banco
Execute no phpMyAdmin:
```sql
SHOW TABLES;
DESCRIBE products;
```

#### Solução 3: Verificar se o domínio está apontado corretamente
- No painel do InfinityFree, verifique se o domínio `7keys.ct.ws` está adicionado
- Verifique os registros DNS do domínio

### 7. Se nada funcionar:

1. Verifique os logs de erro do servidor no painel do InfinityFree
2. Entre em contato com o suporte do InfinityFree
3. Considere migrar para a Hostinger (como discutido anteriormente)

---

## ⚠️ IMPORTANTE:

**DELETE os arquivos de teste após resolver o problema:**
- `test.php`
- `index_safe.php`
- `info.php` (se criado)

Estes arquivos podem expor informações sensíveis do sistema!


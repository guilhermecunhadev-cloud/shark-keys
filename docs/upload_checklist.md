# ✅ Checklist de Upload para o Servidor

## Estrutura de Diretórios que DEVE existir no servidor:

```
htdocs/
├── .htaccess
├── index.php
├── config/
│   ├── app.php
│   ├── db.php
│   └── kakto.php
├── includes/
│   ├── header.php
│   ├── session.php
│   └── footer.php
├── pages/
│   ├── products.php
│   ├── product.php
│   ├── checkout.php
│   └── ...
├── assets/
│   ├── css/
│   │   └── styles.css
│   └── img/
├── auth/
│   ├── login.php
│   ├── register.php
│   └── logout.php
├── admin/
│   └── ...
└── ...
```

## Como fazer upload corretamente:

### Opção 1: File Manager do InfinityFree
1. Acesse o painel do InfinityFree
2. Vá em **File Manager**
3. Navegue até a pasta `htdocs` (ou `public_html`)
4. Faça upload de TODOS os arquivos mantendo a estrutura de pastas

### Opção 2: FTP
1. Use um cliente FTP (FileZilla, WinSCP, etc.)
2. Conecte-se ao servidor do InfinityFree
3. Navegue até `htdocs` (ou `public_html`)
4. Faça upload mantendo a estrutura de diretórios

## ⚠️ IMPORTANTE:

1. **Mantenha a estrutura de pastas** - não coloque tudo na raiz
2. **Todos os arquivos devem estar em `htdocs/`** (não em subpastas)
3. **Verifique as permissões:**
   - Arquivos: 644
   - Diretórios: 755

## Verificação após upload:

1. Acesse: `https://7keys.ct.ws/verificar_estrutura.php`
2. Verifique se todos os arquivos aparecem como ✅
3. Se algum aparecer como ❌, faça upload novamente


# Delícias da Vovó - Site da Confeitaria

Este é um site completo para a confeitaria "Delícias da Vovó", desenvolvido com HTML, CSS, JavaScript e PHP.

## 📁 Estrutura do Projeto

```
/
├── index.html          # Página principal do site
├── style.css           # Estilos CSS personalizados
├── script.js           # JavaScript para funcionalidades
├── processar-pedido.php # Backend PHP para processar pedidos
├── admin.php           # Painel administrativo
├── pedidos.json        # Arquivo de armazenamento dos pedidos
└── README.md           # Esta documentação
```

## 🎯 Funcionalidades

### Para Clientes:
- **Página Inicial**: Apresentação da confeitaria com logo da vovó
- **Cardápio**: Visualização de produtos com imagens e preços
- **Carrinho**: Sistema completo de carrinho de compras
  - Adicionar/remover items
  - Controle de quantidade
  - Cálculo automático do total
- **Contato**: Links para WhatsApp e Instagram
- **Finalização**: Página de agradecimento após o pedido

### Para Administradores:
- **Painel Admin**: Visualização de todos os pedidos
- **Estatísticas**: Total de pedidos, faturamento e pedidos do dia
- **Detalhamento**: Informações completas de cada pedido

## 🚀 Como Usar

### 1. Configuração Básica
1. Faça o upload de todos os arquivos para seu servidor web
2. Certifique-se de que o PHP está habilitado no servidor
3. Dê permissão de escrita para o arquivo `pedidos.json`

### 2. Acesso ao Site
- **Site Principal**: `https://seudominio.com/index.html`
- **Painel Admin**: `https://seudominio.com/admin.php`

### 3. Configuração do WhatsApp
No arquivo `script.js`, altere o número do WhatsApp na linha:
```javascript
window.open(`https://wa.me/5511999999999?text=${message}`, '_blank');
```
Substitua `5511999999999` pelo seu número real.

### 4. Configuração do Instagram
No arquivo `script.js`, altere o Instagram na linha:
```javascript
window.open('https://instagram.com/deliciasdavovo', '_blank');
```
Substitua pela URL do seu Instagram.

## 🛠️ Personalização

### Alterando o Menu
No arquivo `script.js`, edite o array `menuItems`:
```javascript
const menuItems = [
    {
        id: '1',
        name: 'Nome do Produto',
        price: 25.00,
        image: 'URL_DA_IMAGEM'
    },
    // Adicione mais produtos aqui
];
```

### Alterando Cores
No arquivo `style.css`, as principais cores estão definidas como:
- **Cor principal**: `#92400e` (marrom da vovó)
- **Background**: `#fceae8` (rosa claro)
- **Texto**: `#7a4b3a` (marrom escuro)

### Alterando a Logo
Substitua a URL da imagem no arquivo `index.html`:
```html
<img src="SUA_LOGO_AQUI" alt="Delícias da Vovó" class="logo-img">
```

## 📧 Sistema de Pedidos

### Como Funciona
1. Cliente adiciona itens ao carrinho
2. Finaliza o pedido
3. Dados são enviados para `processar-pedido.php`
4. Pedido é salvo em `pedidos.json`
5. Email de notificação é simulado

### Configuração de Email (Opcional)
Para emails reais, edite a função `enviarNotificacaoEmail()` em `processar-pedido.php` e configure um sistema como PHPMailer.

### Banco de Dados (Upgrade Futuro)
Atualmente os pedidos são salvos em JSON. Para maior robustez, considere migrar para MySQL:
```sql
CREATE TABLE pedidos (
    id VARCHAR(50) PRIMARY KEY,
    items JSON,
    total DECIMAL(10,2),
    timestamp DATETIME,
    status VARCHAR(20)
);
```

## 📱 Responsividade

O site é totalmente responsivo e funciona bem em:
- Desktops
- Tablets
- Smartphones

## 🔒 Segurança

### Recomendações:
1. **Admin**: Proteja `admin.php` com senha
2. **HTTPS**: Use certificado SSL
3. **Backup**: Faça backup regular do `pedidos.json`
4. **Validação**: O PHP já inclui validações básicas

### Exemplo de Proteção Admin:
Adicione no início do `admin.php`:
```php
<?php
session_start();
if (!isset($_SESSION['admin_logado'])) {
    // Redirecionar para página de login
    header('Location: login.php');
    exit;
}
?>
```

## 🎨 Customização Avançada

### Adicionando Novos Campos
Para adicionar campos como "observações" no pedido:

1. **HTML**: Adicione campo no carrinho
2. **JavaScript**: Capture o valor
3. **PHP**: Processe o campo adicional

### Integrações
- **WhatsApp Business API**: Para mensagens automáticas
- **Mercado Pago/PagSeguro**: Para pagamentos online
- **Google Analytics**: Para métricas de acesso

## 🐛 Troubleshooting

### Pedidos não salvam
- Verifique permissões do arquivo `pedidos.json`
- Confirme se o PHP está funcionando

### Imagens não carregam
- Verifique URLs das imagens
- Considere hospedar imagens localmente

### Layout quebrado
- Confirme se `style.css` está carregando
- Verifique console do navegador para erros

## 📞 Suporte

Para dúvidas sobre implementação, consulte:
- Documentação PHP: https://php.net
- MDN Web Docs: https://developer.mozilla.org

---

**Desenvolvido com ❤️ para Delícias da Vovó**

*Site criado para proporcionar a melhor experiência aos clientes da confeitaria, mantendo a simplicidade e o carinho que só a vovó sabe fazer!*
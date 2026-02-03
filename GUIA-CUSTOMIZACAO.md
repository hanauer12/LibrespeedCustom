# Guia de Customização do LibreSpeed

## Estrutura do Projeto

```
LibresppedCustom/
├── librespeed/              # Código original do LibreSpeed (não editar)
├── custom-frontend/         # Seus arquivos customizados
│   ├── index.html          # HTML principal (EDITE ESTE)
│   └── assets/             # Seus assets (logo, imagens, etc)
│       └── favicon.ico
├── docker-compose.yml       # Configuração Docker
└── GUIA-CUSTOMIZACAO.md    # Este arquivo
```

## Como Rodar

1. **Iniciar o servidor:**
   ```bash
   docker-compose up -d
   ```

2. **Acessar:**
   Abra no navegador: `http://localhost:8080`

3. **Ver logs:**
   ```bash
   docker-compose logs -f
   ```

4. **Parar:**
   ```bash
   docker-compose down
   ```

## Customizações Principais

### 1. Cores e Estilo

Edite o arquivo `custom-frontend/index.html` na seção `<style>`:

**Cores de fundo e texto:**
```css
/* Linha 204-208 */
html,body{
    background:#FFFFFF;  /* Cor de fundo - MUDE AQUI */
    color:#202020;       /* Cor do texto - MUDE AQUI */
}
```

**Cores dos medidores (gauges):**
```css
/* Linha 87-90 */
var dlColor="#6060AA",    /* Cor do download - MUDE AQUI */
    ulColor="#616161";    /* Cor do upload - MUDE AQUI */
```

**Botão Start:**
```css
/* Linha 235-256 */
#startStopBtn{
    color:#6060AA;                    /* Cor do texto - MUDE */
    border:0.15em solid #6060FF;      /* Cor da borda - MUDE */
}
#startStopBtn.running{
    background-color:#FF3030;         /* Cor quando rodando - MUDE */
    border-color:#FF6060;             /* Borda quando rodando - MUDE */
}
```

**Ping e Jitter:**
```css
/* Linha 441 e 446 no HTML */
<div id="pingText" class="meterText" style="color:#AA6060"></div>  /* MUDE A COR */
<div id="jitText" class="meterText" style="color:#AA6060"></div>   /* MUDE A COR */
```

### 2. Logo e Título

**Alterar o título:**
```html
<!-- Linha 427 -->
<h1>LibreSpeed</h1>  <!-- MUDE PARA SEU TÍTULO -->
```

**Adicionar logo:**
```html
<!-- Adicione após a linha 427 -->
<h1>
    <img src="assets/logo.png" alt="Logo" style="height:60px; vertical-align:middle;">
    Seu Título Aqui
</h1>
```

**Favicon:**
Substitua o arquivo `custom-frontend/assets/favicon.ico` pelo seu próprio favicon.

### 3. Modificar Layout Completo

**Remover link do GitHub:**
```html
<!-- Linha 474 - Comente ou remova -->
<!-- <a href="https://github.com/librespeed/speedtest">Source code</a> -->
```

**Adicionar footer customizado:**
```html
<!-- Adicione antes de </div> na linha 475 -->
<div id="customFooter" style="margin-top: 2em; color: #808080;">
    <p>© 2026 Sua Empresa - Todos os direitos reservados</p>
</div>
```

**Reorganizar elementos:**
Você pode mover os blocos HTML das linhas 437-473 para reorganizar:
- `#test` - Área dos testes
- `#serverArea` - Seletor de servidor
- `#ipArea` - Exibição do IP
- `#shareArea` - Área de compartilhamento

### 4. Textos e Labels

**Mudar texto do botão:**
```css
/* Linha 257-262 */
#startStopBtn:before{
    content:"Start";      /* MUDE PARA "Iniciar", "Testar", etc */
}
#startStopBtn.running:before{
    content:"Abort";      /* MUDE PARA "Parar", "Cancelar", etc */
}
```

**Mudar labels dos testes:**
```html
<!-- Linha 440, 445, 452, 458 -->
<div class="testName">Ping</div>     <!-- MUDE -->
<div class="testName">Jitter</div>   <!-- MUDE -->
<div class="testName">Download</div> <!-- MUDE -->
<div class="testName">Upload</div>   <!-- MUDE -->
```

### 5. Dark Mode

O tema escuro é automático baseado na preferência do sistema. Para customizar:

```css
/* Linha 404-422 */
@media all and (prefers-color-scheme: dark){
    html,body,#loading{
        background:#202020;  /* MUDE cor de fundo dark mode */
        color:#F4F4F4;       /* MUDE cor de texto dark mode */
    }
}
```

### 6. Adicionar CSS Externo

Para melhor organização, você pode criar um arquivo CSS separado:

1. Crie `custom-frontend/assets/custom.css`
2. Adicione no `<head>` do index.html:
   ```html
   <link rel="stylesheet" href="assets/custom.css">
   ```

### 7. Configurações do Servidor

Edite `docker-compose.yml` para configurar:

```yaml
environment:
  - TELEMETRY=true              # Salvar resultados
  - PASSWORD=password           # Senha admin
  - EMAIL=seu@email.com         # Seu email
  - DISTANCE=km                 # ou 'mi' para milhas
```

## Exemplo de Customização Rápida

Para uma customização rápida com sua marca, edite:

1. **Linha 427** - Título
2. **Linha 87-90** - Cores dos gauges
3. **Linha 204-208** - Cores de fundo
4. **Linha 235-256** - Cor do botão
5. Substitua `custom-frontend/assets/favicon.ico`

## Aplicar Mudanças

Após editar os arquivos:

```bash
# Recarregar o container
docker-compose restart

# Ou se mudou docker-compose.yml
docker-compose down
docker-compose up -d
```

## Dicas

- Use um editor de código (VS Code, Sublime) para editar
- Teste em diferentes navegadores
- Mantenha backup do index.html original
- Use DevTools do navegador (F12) para testar cores antes de aplicar
- Valide seu HTML/CSS em https://validator.w3.org/

## Recursos Adicionais

- Paletas de cores: https://coolors.co/
- Ícones: https://www.flaticon.com/
- Fontes: https://fonts.google.com/
- Documentação oficial: https://github.com/librespeed/speedtest

## Suporte

Para dúvidas sobre o LibreSpeed original: https://github.com/librespeed/speedtest/issues

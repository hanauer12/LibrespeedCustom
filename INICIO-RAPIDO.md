# 🚀 Início Rápido

## 📦 O que você tem agora

```
LibresppedCustom/
├── 📂 librespeed/              # Código original do LibreSpeed
├── 📂 custom-frontend/         # 🎨 SEUS ARQUIVOS CUSTOMIZADOS
│   ├── index.html              # ✏️ HTML já com customizações básicas
│   └── assets/                 # 🖼️ Coloque logo, favicon, CSS aqui
│       ├── favicon.ico
│       └── custom-example.css  # 💡 Exemplo de CSS customizado
├── 🐳 docker-compose.yml       # Configuração Docker
├── 📄 Scripts úteis:
│   ├── start.sh                # ▶️ Iniciar servidor
│   ├── stop.sh                 # ⏹️ Parar servidor
│   ├── restart.sh              # 🔄 Reiniciar servidor
│   └── logs.sh                 # 📋 Ver logs
└── 📚 Documentação:
    ├── README.md               # Visão geral
    ├── GUIA-CUSTOMIZACAO.md    # 🎨 Guia completo de customização
    └── DEPLOY.md               # 🚀 Como fazer deploy em produção
```

## ⚡ Como Iniciar (3 passos)

### 1️⃣ Inicie o servidor

```bash
./start.sh
```

### 2️⃣ Abra no navegador

```
http://localhost:8080
```

### 3️⃣ Pronto! 🎉

O LibreSpeed está rodando com customizações básicas já aplicadas:
- Título em português: "Teste de Velocidade"
- Botões traduzidos: "Iniciar" / "Parar"
- Comentários indicando onde customizar

---

## 🎨 Como Customizar

### Customização Rápida (5 minutos)

Edite `custom-frontend/index.html`:

1. **Mudar título** (linha ~429):
   ```html
   <h1>Seu Título Aqui</h1>
   ```

2. **Adicionar logo** (linha ~432, descomente):
   ```html
   <img src="assets/logo.png" alt="Logo" style="height:60px;">
   ```
   - Coloque seu logo em: `custom-frontend/assets/logo.png`

3. **Mudar cores** (linha ~91):
   ```javascript
   var dlColor="#10b981",    // Verde para download
       ulColor="#f59e0b";    // Laranja para upload
   ```

4. **Reinicie:**
   ```bash
   ./restart.sh
   ```

### Customização Avançada

Veja o arquivo **GUIA-CUSTOMIZACAO.md** para:
- Mudar layout completo
- Adicionar CSS customizado
- Modificar comportamento
- Dark mode
- E muito mais!

---

## 🛠️ Scripts Disponíveis

```bash
./start.sh      # Inicia o servidor
./stop.sh       # Para o servidor
./restart.sh    # Reinicia (use após editar arquivos)
./logs.sh       # Vê logs em tempo real
```

---

## 📝 Exemplo Prático

### Adicionar seu logo:

1. Coloque seu logo em: `custom-frontend/assets/logo.png`

2. Edite `custom-frontend/index.html`, linha ~432:
   ```html
   <!-- Descomente esta linha: -->
   <img src="assets/logo.png" alt="Logo" style="height:60px; margin-bottom:20px;">
   ```

3. Reinicie:
   ```bash
   ./restart.sh
   ```

4. Recarregue a página: http://localhost:8080

---

## 🎯 Próximos Passos

### Para desenvolvimento:
1. ✅ Customizar cores e logo (acima)
2. ✅ Testar no navegador
3. ✅ Fazer ajustes finos
4. ✅ Consultar GUIA-CUSTOMIZACAO.md quando precisar

### Para produção:
1. ✅ Finalizar customizações
2. ✅ Ler DEPLOY.md
3. ✅ Configurar servidor
4. ✅ Adicionar domínio e SSL

---

## ❓ Precisa de Ajuda?

### Arquivos de referência:
- **README.md** - Visão geral do projeto
- **GUIA-CUSTOMIZACAO.md** - Guia completo de customização
- **DEPLOY.md** - Como fazer deploy em produção

### Exemplo de CSS avançado:
- `custom-frontend/assets/custom-example.css` - CSS moderno de exemplo

### Comandos úteis:
```bash
# Ver status
docker-compose ps

# Ver logs
./logs.sh

# Reiniciar após mudanças
./restart.sh

# Parar tudo
./stop.sh
```

---

## 🐛 Problemas Comuns

### "Porta 8080 já em uso"
Edite `docker-compose.yml` e mude a porta:
```yaml
ports:
  - "8081:80"  # Mude 8080 para outra porta
```

### "Mudanças não aparecem"
1. Reinicie: `./restart.sh`
2. Limpe cache do navegador (Ctrl+Shift+R)

### "Docker não está rodando"
1. Inicie o Docker Desktop
2. Execute: `./start.sh`

---

## 📊 O que está customizado

Seu `index.html` já tem estas customizações:
- ✅ Título: "Teste de Velocidade"
- ✅ Botões em português
- ✅ Comentários indicando onde customizar
- ✅ Favicon configurado
- ✅ Preparado para adicionar logo

---

**Feito com ❤️ usando LibreSpeed + Docker**

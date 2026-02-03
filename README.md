# LibreSpeed Customizado

Instalação customizada do LibreSpeed com front-end personalizado usando Docker.

## Início Rápido

### Usando os scripts (mais fácil):

```bash
# 1. Iniciar o servidor
./start.sh

# 2. Acessar no navegador
http://localhost:8080

# 3. Ver logs
./logs.sh

# 4. Reiniciar (após fazer mudanças)
./restart.sh

# 5. Parar
./stop.sh
```

### Usando Docker Compose diretamente:

```bash
# 1. Iniciar o servidor
docker-compose up -d

# 2. Acessar no navegador
http://localhost:8080

# 3. Ver logs
docker-compose logs -f

# 4. Parar
docker-compose down
```

## Customizar

1. Edite `custom-frontend/index.html` para modificar:
   - Cores e estilo
   - Logo e título
   - Layout e estrutura
   - Textos

2. Adicione seus assets em `custom-frontend/assets/`:
   - Logo
   - Favicon
   - Imagens personalizadas

3. Reinicie o container:
   ```bash
   docker-compose restart
   ```

## Documentação

Veja o arquivo `GUIA-CUSTOMIZACAO.md` para instruções detalhadas de customização.

## Estrutura

```
LibresppedCustom/
├── librespeed/              # Código original (não editar)
├── custom-frontend/         # Seus arquivos customizados
│   ├── index.html          # HTML principal
│   └── assets/             # Logo, favicon, etc
├── docker-compose.yml       # Configuração Docker
├── README.md               # Este arquivo
└── GUIA-CUSTOMIZACAO.md    # Guia completo
```

## Configurações

Edite `docker-compose.yml` para configurar:
- Porta (padrão: 8080)
- Email para contato
- Telemetria
- Senha admin

## Requisitos

- Docker
- Docker Compose

## Porta

O servidor roda na porta **8080** por padrão. Para mudar, edite a linha `ports` em `docker-compose.yml`:

```yaml
ports:
  - "SUAPORTA:80"
```
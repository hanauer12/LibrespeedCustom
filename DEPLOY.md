# Guia de Deploy - LibreSpeed Customizado

## Deploy Local (Desenvolvimento)

### Requisitos
- Docker
- Docker Compose

### Passos

1. **Iniciar o servidor:**
   ```bash
   docker-compose up -d
   ```

2. **Verificar status:**
   ```bash
   docker-compose ps
   ```

3. **Acessar:**
   ```
   http://localhost:8080
   ```

4. **Ver logs em tempo real:**
   ```bash
   docker-compose logs -f librespeed
   ```

5. **Reiniciar após mudanças:**
   ```bash
   docker-compose restart
   ```

6. **Parar:**
   ```bash
   docker-compose down
   ```

---

## Deploy em Servidor (Produção)

### Opção 1: VPS com Docker

**Requisitos:**
- VPS (AWS, DigitalOcean, Linode, etc)
- Ubuntu/Debian
- Domínio apontado para o IP do servidor (opcional, mas recomendado)

**1. Instalar Docker no servidor:**
```bash
# Atualizar sistema
sudo apt update && sudo apt upgrade -y

# Instalar Docker
curl -fsSL https://get.docker.com -o get-docker.sh
sudo sh get-docker.sh

# Instalar Docker Compose
sudo apt install docker-compose -y

# Adicionar usuário ao grupo docker
sudo usermod -aG docker $USER
```

**2. Enviar arquivos para o servidor:**
```bash
# No seu computador local
scp -r LibresppedCustom usuario@seu-servidor.com:/home/usuario/
```

Ou use Git:
```bash
# No servidor
git clone seu-repositorio.git
cd LibresppedCustom
```

**3. Configurar e iniciar:**
```bash
# No servidor
cd LibresppedCustom
docker-compose up -d
```

**4. Configurar firewall:**
```bash
sudo ufw allow 8080/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw enable
```

---

### Opção 2: Com Nginx Reverse Proxy e SSL

**1. Criar arquivo docker-compose-prod.yml:**
```yaml
version: '3.8'

services:
  librespeed:
    build:
      context: ./librespeed
      dockerfile: Dockerfile
    container_name: librespeed-custom
    expose:
      - "80"
    environment:
      - MODE=standalone
      - TELEMETRY=true
      - PASSWORD=MUDE_ESTA_SENHA
      - EMAIL=seu@email.com
    volumes:
      - ./custom-frontend/index.html:/var/www/html/index.html
      - ./custom-frontend/assets:/var/www/html/assets
    restart: unless-stopped
    networks:
      - web

  nginx:
    image: nginx:alpine
    container_name: nginx-proxy
    ports:
      - "80:80"
      - "443:443"
    volumes:
      - ./nginx.conf:/etc/nginx/nginx.conf:ro
      - ./ssl:/etc/nginx/ssl:ro
    depends_on:
      - librespeed
    restart: unless-stopped
    networks:
      - web

networks:
  web:
    driver: bridge
```

**2. Criar nginx.conf:**
```nginx
events {
    worker_connections 1024;
}

http {
    upstream librespeed {
        server librespeed:80;
    }

    server {
        listen 80;
        server_name seu-dominio.com www.seu-dominio.com;

        # Redirecionar para HTTPS
        return 301 https://$server_name$request_uri;
    }

    server {
        listen 443 ssl http2;
        server_name seu-dominio.com www.seu-dominio.com;

        # SSL
        ssl_certificate /etc/nginx/ssl/cert.pem;
        ssl_certificate_key /etc/nginx/ssl/key.pem;

        # Configurações SSL
        ssl_protocols TLSv1.2 TLSv1.3;
        ssl_ciphers HIGH:!aNULL:!MD5;

        location / {
            proxy_pass http://librespeed;
            proxy_set_header Host $host;
            proxy_set_header X-Real-IP $remote_addr;
            proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
            proxy_set_header X-Forwarded-Proto $scheme;
        }
    }
}
```

**3. Gerar certificado SSL com Let's Encrypt:**
```bash
# Instalar certbot
sudo apt install certbot -y

# Gerar certificado
sudo certbot certonly --standalone -d seu-dominio.com -d www.seu-dominio.com

# Copiar certificados
sudo mkdir -p ssl
sudo cp /etc/letsencrypt/live/seu-dominio.com/fullchain.pem ssl/cert.pem
sudo cp /etc/letsencrypt/live/seu-dominio.com/privkey.pem ssl/key.pem
```

**4. Iniciar com produção:**
```bash
docker-compose -f docker-compose-prod.yml up -d
```

---

### Opção 3: Deploy Simples (Porta 80)

Edite `docker-compose.yml` e mude a porta:

```yaml
ports:
  - "80:80"  # Ao invés de 8080:80
```

Depois:
```bash
docker-compose up -d
```

---

## Manutenção

### Backup
```bash
# Backup dos dados
docker-compose exec librespeed tar -czf /backup.tar.gz /var/www/html
docker cp librespeed-custom:/backup.tar.gz ./backup-$(date +%Y%m%d).tar.gz
```

### Atualização
```bash
# Parar containers
docker-compose down

# Atualizar código
git pull

# Reconstruir e iniciar
docker-compose up -d --build
```

### Monitoramento
```bash
# Ver uso de recursos
docker stats

# Ver logs
docker-compose logs -f --tail=100

# Verificar saúde
docker-compose ps
```

---

## Troubleshooting

### Container não inicia
```bash
# Ver logs detalhados
docker-compose logs librespeed

# Verificar portas em uso
sudo netstat -tulpn | grep :8080
```

### Mudanças não aparecem
```bash
# Limpar cache e reconstruir
docker-compose down
docker-compose build --no-cache
docker-compose up -d
```

### Performance ruim
- Aumente recursos do servidor
- Verifique conexão de rede
- Monitore com `docker stats`

---

## URLs Úteis

- **Aplicação:** http://seu-servidor:8080
- **Resultados:** http://seu-servidor:8080/results/
- **Backend API:** http://seu-servidor:8080/backend/

---

## Segurança

1. **Mude a senha padrão** em `docker-compose.yml`
2. **Use HTTPS** em produção
3. **Configure firewall** adequadamente
4. **Mantenha Docker atualizado**
5. **Faça backups regulares**

---

## Suporte

- Documentação LibreSpeed: https://github.com/librespeed/speedtest
- Docker: https://docs.docker.com/
- Nginx: https://nginx.org/en/docs/
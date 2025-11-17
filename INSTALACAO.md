# 🚀 Guia de Instalação Rápida

## Passo 1: Upload para o Servidor

1. Extraia o arquivo `sistema_esportes_completo.zip`
2. Faça upload de **todos os arquivos** para o diretório `public_html` do seu servidor Hostinger
3. Aguarde a conclusão do upload (pode levar alguns minutos)

## Passo 2: Configurar Permissões

Acesse o **Terminal SSH** ou **File Manager** do Hostinger e execute:

```bash
chmod 755 database/
chmod 666 database/database.sqlite
chmod 755 uploads/
chmod 755 uploads/logos/
chmod 755 uploads/photos/
chmod 755 uploads/events/
```

**Ou via File Manager:**
- Clique com botão direito em cada pasta/arquivo
- Selecione "Permissions" ou "Permissões"
- Configure conforme indicado acima

## Passo 3: Verificar .htaccess

Certifique-se de que o arquivo `.htaccess` está na raiz do `public_html` e visível.

**Se não estiver visível:**
- No File Manager, habilite "Show Hidden Files" (Mostrar Arquivos Ocultos)

## Passo 4: Acessar o Sistema

### Landing Page
Acesse: `https://seudominio.com/`

### Login do Sistema
Acesse: `https://seudominio.com/app/login.php`

### Primeiro Acesso (Superadmin)
- **E-mail**: `superadmin@sistema.com`
- **Senha**: `admin123`

⚠️ **ALTERE A SENHA IMEDIATAMENTE!**

## Passo 5: Configurar Primeira Secretaria

1. Faça login como Superadmin
2. Acesse "Gerenciar Secretarias"
3. Clique em "Nova Secretaria"
4. Preencha:
   - Nome da Secretaria
   - Faça upload do logo (opcional)
   - Escolha as cores (opcional)
5. Clique em "Criar Secretaria"

## Passo 6: Criar Administrador

1. No dashboard do Superadmin, acesse "Gerenciar Administradores"
2. Clique em "Novo Administrador"
3. Preencha:
   - Nome
   - E-mail
   - Senha
   - Selecione a Secretaria
4. Clique em "Criar Administrador"

## Passo 7: Configurar como Admin

1. Faça logout do Superadmin
2. Faça login com o e-mail e senha do Admin criado
3. Acesse "Configurações" para personalizar:
   - Logo da secretaria
   - Cores do tema
   - Nome e informações
4. Crie as modalidades esportivas:
   - Corrida
   - Caminhada
   - Dança
   - Capoeira
   - Karatê
   - Etc.
5. Crie os professores

## Passo 8: Professores Criam Alunos

1. Professores fazem login
2. Cadastram alunos
3. Criam grupos/turmas
4. Criam planos de atividades
5. Cadastram eventos

## Passo 9: Alunos Acessam PWA

1. Alunos acessam `https://seudominio.com/app/aluno/dashboard.php`
2. Fazem login
3. Podem instalar o app no celular (PWA)
4. Visualizam atividades e eventos

## ✅ Checklist de Instalação

- [ ] Arquivos enviados para public_html
- [ ] Permissões configuradas
- [ ] .htaccess presente e visível
- [ ] Landing page acessível
- [ ] Login funcionando
- [ ] Superadmin acessado
- [ ] Senha do superadmin alterada
- [ ] Primeira secretaria criada
- [ ] Admin criado
- [ ] Personalização configurada
- [ ] Modalidades cadastradas
- [ ] Professores cadastrados

## 🆘 Problemas Comuns

### "Erro ao conectar com o banco de dados"
**Solução**: Verifique as permissões do arquivo `database/database.sqlite` (deve ser 666)

### "Página não encontrada" ou "404"
**Solução**: Verifique se o `.htaccess` está presente e se o mod_rewrite está habilitado

### "Erro ao fazer upload de imagem"
**Solução**: Verifique as permissões da pasta `uploads/` (deve ser 755)

### Página em branco
**Solução**: Verifique os logs de erro do PHP no painel do Hostinger

### Login não funciona
**Solução**: Limpe o cache do navegador e tente novamente

## 📞 Suporte

Se precisar de ajuda:
1. Verifique o arquivo `README.md` completo
2. Consulte a documentação do sistema
3. Entre em contato com o suporte

## 🎉 Pronto!

Seu sistema está instalado e funcionando! Agora você pode:
- Gerenciar múltiplas secretarias
- Cadastrar professores e alunos
- Criar atividades e eventos
- Acompanhar métricas e relatórios
- Oferecer app PWA para alunos

---

**Boa gestão esportiva!** 🏃‍♂️⚽🏀🎾

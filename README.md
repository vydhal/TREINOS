# Sistema de Gestão de Secretaria de Esportes e Lazer

Sistema completo e moderno para gerenciamento de secretarias de esportes, com suporte a múltiplas modalidades esportivas, gestão de professores, alunos, atividades e eventos.

## 🚀 Funcionalidades

### Multi-tenant
- Gerenciamento de múltiplas secretarias em um único sistema
- Isolamento completo de dados entre secretarias
- Personalização individual (logo, cores, marca)

### Hierarquia de Usuários
1. **Superadmin**: Gerencia secretarias e administradores
2. **Admin**: Gerencia professores, modalidades e visualiza relatórios
3. **Professor**: Gerencia alunos, grupos, atividades e eventos
4. **Aluno**: Acessa atividades, eventos e acompanha progresso

### Recursos Principais
- ✅ Gestão de múltiplas modalidades esportivas
- ✅ Cadastro e gestão de alunos
- ✅ Criação de planos de atividades personalizados
- ✅ Organização em grupos/turmas
- ✅ Calendário de eventos com visibilidade configurável
- ✅ Dashboards gerenciais com gráficos
- ✅ Relatórios detalhados
- ✅ PWA (Progressive Web App) para alunos
- ✅ Interface mobile-first e responsiva

## 📋 Requisitos

- PHP 7.4 ou superior
- SQLite 3
- Apache com mod_rewrite habilitado
- Extensões PHP: PDO, PDO_SQLite, GD, mbstring

## 🔧 Instalação

### 1. Upload dos Arquivos
Faça upload de todos os arquivos para o diretório `public_html` do seu servidor.

### 2. Permissões
Configure as permissões dos diretórios:

```bash
chmod 755 database/
chmod 666 database/database.sqlite
chmod 755 uploads/
chmod 755 uploads/logos/
chmod 755 uploads/photos/
chmod 755 uploads/events/
```

### 3. Configuração do Apache
Certifique-se de que o arquivo `.htaccess` está funcionando corretamente e que o `mod_rewrite` está habilitado.

### 4. Acesso Inicial
Acesse o sistema através do navegador:
- **Landing Page**: `https://seudominio.com/`
- **Login**: `https://seudominio.com/app/login.php`

### 5. Primeiro Acesso (Superadmin)
Use as credenciais padrão do superadmin:
- **E-mail**: superadmin@sistema.com
- **Senha**: admin123

⚠️ **IMPORTANTE**: Altere a senha do superadmin imediatamente após o primeiro acesso!

## 📱 Estrutura do Sistema

```
/
├── index.php                 # Landing page institucional
├── app/                      # Sistema principal
│   ├── login.php            # Login
│   ├── logout.php           # Logout
│   ├── superadmin/          # Área do Superadmin
│   ├── admin/               # Área do Admin
│   ├── professor/           # Área do Professor
│   └── aluno/               # Área do Aluno (PWA)
├── assets/                  # Recursos estáticos
├── database/                # Banco de dados SQLite
├── src/                     # Classes e lógica
│   ├── classes/            # Classes do sistema
│   ├── middleware/         # Middlewares
│   └── helpers/            # Funções auxiliares
├── uploads/                 # Arquivos enviados
└── .htaccess               # Configuração Apache
```

## 🎯 Fluxo de Uso

### 1. Superadmin cria Secretaria
- Acessa `/app/superadmin/dashboard.php`
- Cria nova secretaria com logo e cores personalizadas
- Define nome e configurações básicas

### 2. Superadmin cria Admin
- Cadastra administrador para a secretaria
- Define e-mail e senha de acesso

### 3. Admin personaliza Secretaria
- Acessa `/app/admin/dashboard.php`
- Ajusta logo, cores e configurações
- Cria modalidades esportivas

### 4. Admin cria Professores
- Cadastra professores
- Atribui modalidades

### 5. Professor gerencia Alunos
- Acessa `/app/professor/dashboard.php`
- Cadastra alunos
- Cria grupos/turmas
- Cria planos de atividades
- Cadastra eventos

### 6. Aluno acessa via PWA
- Acessa `/app/aluno/dashboard.php`
- Visualiza atividades
- Marca como concluído
- Dá feedback
- Vê calendário de eventos

## 🎨 Personalização

Cada secretaria pode personalizar:
- **Logo**: Upload de imagem
- **Cor Primária**: Cor principal da interface
- **Cor Secundária**: Cor de destaque
- **Nome**: Nome da secretaria

As cores são aplicadas dinamicamente via CSS variables.

## 🔒 Segurança

- Senhas hasheadas com bcrypt (password_hash)
- Prepared statements (PDO) para prevenir SQL Injection
- Sanitização de inputs
- Validação de uploads
- Proteção CSRF
- Isolamento de dados por tenant
- Foreign keys habilitadas no SQLite

## 📊 Banco de Dados

O sistema utiliza SQLite com as seguintes tabelas principais:
- `tenants` - Secretarias
- `users` - Usuários (todos os perfis)
- `sports` - Modalidades esportivas
- `groups` - Grupos/turmas
- `activity_plans` - Planos de atividades
- `activity_days` - Dias do plano
- `activity_items` - Itens/atividades
- `events` - Eventos
- `anamnesis_forms` - Formulários de anamnese
- `physical_assessments` - Avaliações físicas
- `attendance` - Presenças

## 🌐 PWA (Progressive Web App)

O sistema é um PWA completo para alunos:
- Instalável no smartphone
- Funciona offline (cache de dados)
- Notificações push (futuro)
- Interface otimizada para mobile

Arquivos PWA:
- `manifest.json` - Configuração do app
- `service-worker.js` - Service Worker para cache

## 📈 Dashboards e Relatórios

### Dashboard do Admin
- Total de alunos ativos
- Total de professores
- Total de modalidades
- Gráficos de evolução
- Distribuição por modalidade
- Frequência por dia da semana

### Dashboard do Professor
- Alunos cadastrados
- Atividades criadas
- Taxa de conclusão
- Próximos eventos

### Dashboard do Aluno
- Atividades pendentes
- Progresso pessoal
- Próximos eventos
- Histórico

## 🛠️ Tecnologias Utilizadas

### Backend
- PHP 7.4+
- SQLite 3
- PDO

### Frontend
- Tailwind CSS 2.x (via CDN)
- Font Awesome 6.x (ícones)
- Chart.js 3.x (gráficos)
- Vanilla JavaScript

### PWA
- Service Worker API
- Cache API
- Web App Manifest

## 📝 Notas Importantes

1. **Backup Regular**: Faça backup do arquivo `database/database.sqlite` regularmente
2. **Permissões**: Mantenha as permissões corretas nos diretórios
3. **Segurança**: Altere senhas padrão imediatamente
4. **HTTPS**: Use HTTPS em produção (descomente no .htaccess)
5. **Uploads**: Limite o tamanho de uploads conforme necessário

## 🐛 Troubleshooting

### Erro de permissão no banco de dados
```bash
chmod 666 database/database.sqlite
chmod 755 database/
```

### .htaccess não funciona
Verifique se `mod_rewrite` está habilitado no Apache.

### Uploads não funcionam
```bash
chmod 755 uploads/
chmod 755 uploads/logos/
chmod 755 uploads/photos/
chmod 755 uploads/events/
```

### Página em branco
Habilite exibição de erros no PHP:
```php
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

## 📞 Suporte

Para suporte e dúvidas:
- E-mail: contato@sistema.com
- Documentação: Em desenvolvimento

## 📄 Licença

Sistema proprietário. Todos os direitos reservados.

---

**Desenvolvido para Secretarias de Esportes e Lazer** 🏃‍♂️⚽🏀🎾

/**
 * Módulo de Gestão de Mesas
 * 
 * @version 1.0.0
 * @author Dombo Dev
 */

class Mesas {
    /**
     * Inicializa o módulo de mesas
     * @param {Object} config - Configurações do módulo
     * @param {string} config.apiUrl - URL base da API
     * @param {string} config.csrfToken - Token CSRF para segurança
     */
    static init(config) {
        this.apiUrl = config.apiUrl;
        this.csrfToken = config.csrfToken;
        
        // Inicializa eventos
        this.initEvents();
        
        // Carrega dados iniciais
        this.carregarMesas();
        
        console.log('Módulo de Mesas inicializado');
    }

    /**
     * Configura os event listeners
     */
    static initEvents() {
        // Botão de adicionar mesa
        document.getElementById('addTableBtn')?.addEventListener('click', () => this.abrirModalMesa());
        document.getElementById('addFirstTableBtn')?.addEventListener('click', () => this.abrirModalMesa());
        
        // Botão de atualizar
        document.getElementById('refreshTablesBtn')?.addEventListener('click', () => this.carregarMesas());
        
        // Botões de ação nas mesas (delegação de eventos)
        document.querySelector('.tables-grid')?.addEventListener('click', (e) => {
            const btn = e.target.closest('button');
            if (!btn) return;
            
            const tableId = btn.dataset.table;
            
            if (btn.classList.contains('btn-occupy-table')) {
                this.abrirModalOcuparMesa(tableId);
            } else if (btn.classList.contains('btn-reserve-table')) {
                this.abrirModalReservarMesa(tableId);
            } else if (btn.classList.contains('btn-free-table')) {
                this.liberarMesa(tableId);
            } else if (btn.classList.contains('btn-confirm-reservation')) {
                this.confirmarReserva(tableId);
            } else if (btn.classList.contains('btn-cancel-reservation')) {
                this.cancelarReserva(tableId);
            } else if (btn.classList.contains('btn-edit-table')) {
                this.editarMesa(tableId);
            } else if (btn.classList.contains('btn-table-details')) {
                this.verDetalhesMesa(tableId);
            }
        });
        
        // Busca de mesas
        document.getElementById('tableSearch')?.addEventListener('input', (e) => {
            this.filtrarMesas(e.target.value);
        });
    }

    /**
     * Carrega a lista de mesas da API
     */
    static async carregarMesas() {
        try {
            const response = await fetch(`${this.apiUrl}/listar`, {
                headers: {
                    'X-CSRF-Token': this.csrfToken
                }
            });
            
            if (!response.ok) throw new Error('Erro ao carregar mesas');
            
            const { mesas, estatisticas } = await response.json();
            
            // Atualiza a interface (simplificado - na prática você usaria um template engine)
            console.log('Mesas carregadas:', mesas);
            
            // Aqui você implementaria a atualização do DOM
            // Exemplo simplificado:
            const grid = document.querySelector('.tables-grid');
            if (grid) {
                grid.innerHTML = mesas.length ? 
                    this.criarGridMesas(mesas) : 
                    this.criarEstadoVazio();
            }
            
            // Atualiza estatísticas
            this.atualizarEstatisticas(estatisticas);
            
        } catch (error) {
            console.error('Erro ao carregar mesas:', error);
            this.mostrarNotificacao('Erro ao carregar mesas', 'error');
        }
    }

    /**
     * Filtra mesas pelo número ou localização
     * @param {string} termo - Termo de busca
     */
    static filtrarMesas(termo) {
        const termoLower = termo.toLowerCase();
        const mesas = document.querySelectorAll('.table-item');
        
        mesas.forEach(mesa => {
            const textoMesa = mesa.textContent.toLowerCase();
            mesa.style.display = textoMesa.includes(termoLower) ? '' : 'none';
        });
    }

    /**
     * Abre modal para adicionar/editar mesa
     * @param {number|null} id - ID da mesa para edição ou null para nova mesa
     */
    static abrirModalMesa(id = null) {
        // Implementação do modal (usando seu framework de modal ou biblioteca)
        console.log(`Abrir modal para ${id ? 'editar' : 'adicionar'} mesa`, id);
        
        // Exemplo simplificado:
        const modal = document.getElementById('mesaModal');
        if (modal) {
            if (id) {
                // Carrega dados da mesa para edição
                this.carregarDadosMesa(id).then(dados => {
                    // Preenche o formulário do modal com os dados
                    modal.querySelector('h3').textContent = 'Editar Mesa';
                    // ... preencher outros campos
                    modal.style.display = 'block';
                });
            } else {
                // Novo cadastro
                modal.querySelector('h3').textContent = 'Adicionar Mesa';
                // ... limpar campos
                modal.style.display = 'block';
            }
        }
    }

    /**
     * Abre modal para ocupar mesa
     * @param {number} id - ID da mesa
     */
    static abrirModalOcuparMesa(id) {
        console.log('Ocupar mesa:', id);
        // Implementação similar ao abrirModalMesa mas para ocupação
    }

    /**
     * Abre modal para reservar mesa
     * @param {number} id - ID da mesa
     */
    static abrirModalReservarMesa(id) {
        console.log('Reservar mesa:', id);
        // Implementação similar ao abrirModalMesa mas para reserva
    }

    /**
     * Libera uma mesa ocupada
     * @param {number} id - ID da mesa
     */
    static async liberarMesa(id) {
        if (!confirm('Liberar esta mesa?')) return;
        
        try {
            const response = await fetch(`${this.apiUrl}/liberar/${id}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': this.csrfToken
                }
            });
            
            if (!response.ok) throw new Error('Erro ao liberar mesa');
            
            this.mostrarNotificacao('Mesa liberada com sucesso', 'success');
            this.carregarMesas();
            
        } catch (error) {
            console.error('Erro ao liberar mesa:', error);
            this.mostrarNotificacao('Erro ao liberar mesa', 'error');
        }
    }

    /**
     * Confirma uma reserva
     * @param {number} id - ID da mesa
     */
    static async confirmarReserva(id) {
        try {
            const response = await fetch(`${this.apiUrl}/confirmar-reserva/${id}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': this.csrfToken
                }
            });
            
            if (!response.ok) throw new Error('Erro ao confirmar reserva');
            
            this.mostrarNotificacao('Reserva confirmada com sucesso', 'success');
            this.carregarMesas();
            
        } catch (error) {
            console.error('Erro ao confirmar reserva:', error);
            this.mostrarNotificacao('Erro ao confirmar reserva', 'error');
        }
    }

    /**
     * Cancela uma reserva
     * @param {number} id - ID da mesa
     */
    static async cancelarReserva(id) {
        if (!confirm('Cancelar esta reserva?')) return;
        
        try {
            const response = await fetch(`${this.apiUrl}/cancelar-reserva/${id}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': this.csrfToken
                }
            });
            
            if (!response.ok) throw new Error('Erro ao cancelar reserva');
            
            this.mostrarNotificacao('Reserva cancelada com sucesso', 'success');
            this.carregarMesas();
            
        } catch (error) {
            console.error('Erro ao cancelar reserva:', error);
            this.mostrarNotificacao('Erro ao cancelar reserva', 'error');
        }
    }

    /**
     * Carrega dados de uma mesa específica
     * @param {number} id - ID da mesa
     */
    static async carregarDadosMesa(id) {
        try {
            const response = await fetch(`${this.apiUrl}/detalhes/${id}`, {
                headers: {
                    'X-CSRF-Token': this.csrfToken
                }
            });
            
            if (!response.ok) throw new Error('Erro ao carregar dados da mesa');
            
            return await response.json();
            
        } catch (error) {
            console.error('Erro ao carregar dados da mesa:', error);
            this.mostrarNotificacao('Erro ao carregar dados da mesa', 'error');
            return null;
        }
    }

    /**
     * Atualiza as estatísticas na interface
     * @param {Object} stats - Objeto com as estatísticas
     */
    static atualizarEstatisticas(stats) {
        document.querySelector('.badge.bg-primary')?.textContent = stats.total || 0;
        document.querySelector('.badge.bg-danger')?.textContent = stats.ocupadas || 0;
        document.querySelector('.badge.bg-warning')?.textContent = stats.reservadas || 0;
        document.querySelector('.badge.bg-success')?.textContent = stats.livres || 0;
    }

    /**
     * Cria HTML para o grid de mesas
     * @param {Array} mesas - Lista de mesas
     * @returns {string} HTML do grid
     */
    static criarGridMesas(mesas) {
        return mesas.map(mesa => `
            <div class="table-item status-${mesa.status}" data-id="${mesa.id}">
                <div class="table-header">
                    <div class="table-number">${mesa.numero}</div>
                    <div class="table-status-badge">${this.formatarStatus(mesa.status)}</div>
                </div>
                
                <div class="table-info">
                    ${mesa.status !== 'livre' ? `
                        <div class="table-client-info">
                            <i class="fas fa-user"></i>
                            <span>${mesa.cliente_nome || 'Sem nome'}</span>
                        </div>
                        <div class="table-time-info">
                            <i class="far fa-clock"></i>
                            <span>${this.formatarHora(mesa.hora_ocupacao || mesa.hora_reserva)}</span>
                        </div>
                    ` : ''}
                    
                    <div class="table-meta">
                        <span><i class="fas fa-users"></i> ${mesa.capacidade}</span>
                        <span><i class="fas fa-map-marker-alt"></i> ${mesa.localizacao || 'Não especificada'}</span>
                    </div>
                </div>
                
                <div class="table-actions">
                    ${this.criarBotoesAcao(mesa)}
                </div>
            </div>
        `).join('');
    }

    /**
     * Cria os botões de ação conforme o status da mesa
     * @param {Object} mesa - Dados da mesa
     * @returns {string} HTML dos botões
     */
    static criarBotoesAcao(mesa) {
        if (mesa.status === 'ocupada') {
            return `
                <button class="btn btn-sm btn-success btn-free-table" data-table="${mesa.id}">
                    <i class="fas fa-door-open"></i>
                </button>
                <button class="btn btn-sm btn-info btn-edit-table" data-table="${mesa.id}">
                    <i class="fas fa-edit"></i>
                </button>
                <button class="btn btn-sm btn-secondary btn-table-details" data-table="${mesa.id}">
                    <i class="fas fa-info-circle"></i>
                </button>
            `;
        } else if (mesa.status === 'reservada') {
            return `
                <button class="btn btn-sm btn-success btn-confirm-reservation" data-table="${mesa.id}">
                    <i class="fas fa-user-check"></i>
                </button>
                <button class="btn btn-sm btn-danger btn-cancel-reservation" data-table="${mesa.id}">
                    <i class="fas fa-calendar-times"></i>
                </button>
                <button class="btn btn-sm btn-info btn-edit-table" data-table="${mesa.id}">
                    <i class="fas fa-edit"></i>
                </button>
                <button class="btn btn-sm btn-secondary btn-table-details" data-table="${mesa.id}">
                    <i class="fas fa-info-circle"></i>
                </button>
            `;
        } else {
            return `
                <button class="btn btn-sm btn-primary btn-occupy-table" data-table="${mesa.id}">
                    <i class="fas fa-user-plus"></i>
                </button>
                <button class="btn btn-sm btn-warning btn-reserve-table" data-table="${mesa.id}">
                    <i class="fas fa-calendar-plus"></i>
                </button>
                <button class="btn btn-sm btn-info btn-edit-table" data-table="${mesa.id}">
                    <i class="fas fa-edit"></i>
                </button>
                <button class="btn btn-sm btn-secondary btn-table-details" data-table="${mesa.id}">
                    <i class="fas fa-info-circle"></i>
                </button>
            `;
        }
    }

    /**
     * Cria HTML para estado vazio (sem mesas)
     * @returns {string} HTML do estado vazio
     */
    static criarEstadoVazio() {
        return `
            <div class="empty-state">
                <i class="fas fa-table"></i>
                <p>Nenhuma mesa cadastrada</p>
                <button class="btn btn-primary" id="addFirstTableBtn">
                    <i class="fas fa-plus"></i> Adicionar Primeira Mesa
                </button>
            </div>
        `;
    }

    /**
     * Formata o status para exibição
     * @param {string} status - Status da mesa
     * @returns {string} Status formatado
     */
    static formatarStatus(status) {
        return status.charAt(0).toUpperCase() + status.slice(1);
    }

    /**
     * Formata hora para exibição
     * @param {string} hora - Hora no formato do banco de dados
     * @returns {string} Hora formatada
     */
    static formatarHora(hora) {
        return hora ? new Date(hora).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) : '';
    }

    /**
     * Mostra uma notificação para o usuário
     * @param {string} mensagem - Mensagem a ser exibida
     * @param {string} tipo - Tipo de notificação (success, error, warning, info)
     */
    static mostrarNotificacao(mensagem, tipo = 'info') {
        // Implementação simplificada - na prática use uma lib como Toastify ou SweetAlert
        console.log(`[${tipo}] ${mensagem}`);
        alert(`[${tipo.toUpperCase()}] ${mensagem}`);
    }
}

// Exporta a classe para uso global (se necessário)
window.Mesas = Mesas;
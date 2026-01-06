/**
 * Sistema de Gestão de Mesas - JavaScript Controller
 * 
 * @file mesas.js
 * @version 2.0.0
 */

class Mesas {
    static config = {
        apiUrl: '/api/mesas',
        csrfToken: '',
        modalContainer: '#modals-container',
        notificationContainer: '#notifications-container'
    };

    static init(config) {
        // Merge configurações
        Object.assign(this.config, config);
        
        // Verifica elementos necessários no DOM
        if (!$(this.config.modalContainer).length) {
            $('body').append('<div id="modals-container"></div>');
        }
        
        if (!$(this.config.notificationContainer).length) {
            $('body').append('<div id="notifications-container" class="notifications"></div>');
        }
        
        // Inicializa componentes
        this.setupEventListeners();
        this.loadTables();
    }

    static setupEventListeners() {
        // Botões principais
        $(document)
            .on('click', '#refreshTablesBtn, #addFirstTableBtn', () => this.loadTables())
            .on('click', '#addTableBtn', () => this.showAddTableModal())
            .on('input', '#tableSearch', (e) => this.filterTables(e.target.value))
            .on('click', '#exportTablesBtn', () => this.exportTables());
        
        // Delegação de eventos para elementos dinâmicos
        $('.tables-grid').on('click', {
            free: '.btn-free-table',
            occupy: '.btn-occupy-table',
            reserve: '.btn-reserve-table',
            confirm: '.btn-confirm-reservation',
            cancel: '.btn-cancel-reservation',
            edit: '.btn-edit-table',
            details: '.btn-table-details'
        }, (e) => {
            const tableId = $(e.target).closest('[data-table]').data('table');
            
            switch (e.data) {
                case 'free': this.freeTable(tableId); break;
                case 'occupy': this.showOccupyModal(tableId); break;
                case 'reserve': this.showReserveModal(tableId); break;
                case 'confirm': this.confirmReservation(tableId); break;
                case 'cancel': this.cancelReservation(tableId); break;
                case 'edit': this.showEditModal(tableId); break;
                case 'details': this.showTableDetails(tableId); break;
            }
        });
    }

    // =============================================
    // CORE FUNCTIONS
    // =============================================

    static async loadTables() {
        try {
            this.showLoading();
            
            const response = await $.ajax({
                url: this.config.apiUrl,
                method: 'GET',
                headers: { 'X-CSRF-Token': this.config.csrfToken }
            });
            
            this.renderTables(response.mesas);
            this.updateStatistics(response.estatisticas);
            
        } catch (error) {
            console.error('Erro ao carregar mesas:', error);
            this.showError('Erro ao carregar mesas. Tente novamente.');
        } finally {
            this.hideLoading();
        }
    }

    static renderTables(mesas) {
        const $grid = $('.tables-grid');
        
        if (!mesas || mesas.length === 0) {
            $grid.html(`
                <div class="empty-state">
                    <i class="fas fa-table"></i>
                    <p>Nenhuma mesa cadastrada</p>
                    <button class="btn btn-primary" id="addFirstTableBtn">
                        <i class="fas fa-plus"></i> Adicionar Primeira Mesa
                    </button>
                </div>
            `);
            return;
        }

        const html = mesas.map(mesa => this.createTableCard(mesa)).join('');
        $grid.html(html);
    }

    static createTableCard(mesa) {
        const statusClass = `status-${mesa.status}`;
        const statusText = this.capitalizeFirstLetter(mesa.status);
        const timeField = mesa.status === 'ocupada' ? mesa.hora_ocupacao : mesa.hora_reserva;
        
        return `
            <div class="table-item ${statusClass}" data-id="${mesa.id}">
                <div class="table-header">
                    <div class="table-number">${mesa.numero}</div>
                    <div class="table-status-badge">${statusText}</div>
                </div>
                
                <div class="table-info">
                    ${mesa.status !== 'livre' ? `
                        <div class="table-client-info">
                            <i class="fas fa-user"></i>
                            <span>${mesa.cliente_nome || 'Sem nome'}</span>
                        </div>
                        <div class="table-time-info">
                            <i class="far fa-clock"></i>
                            <span>${this.formatTime(timeField)}</span>
                        </div>
                    ` : ''}
                    
                    <div class="table-meta">
                        <span>
                            <i class="fas fa-users"></i>
                            ${mesa.capacidade}
                        </span>
                        <span>
                            <i class="fas fa-map-marker-alt"></i>
                            ${mesa.localizacao || 'Não especificada'}
                        </span>
                    </div>
                </div>
                
                <div class="table-actions">
                    ${this.createActionButtons(mesa)}
                </div>
            </div>
        `;
    }

    static createActionButtons(mesa) {
        const baseBtn = (icon, color, action, text = '') => `
            <button class="btn btn-sm btn-${color} btn-${action}" 
                    data-table="${mesa.id}" 
                    title="${text}">
                <i class="fas fa-${icon}"></i>
                ${text ? ' ' + text : ''}
            </button>
        `;
        
        if (mesa.status === 'ocupada') {
            return baseBtn('door-open', 'success', 'free', 'Liberar') + 
                   baseBtn('edit', 'info', 'edit') + 
                   baseBtn('info-circle', 'secondary', 'details');
        }
        
        if (mesa.status === 'reservada') {
            return baseBtn('user-check', 'success', 'confirm', 'Confirmar') + 
                   baseBtn('calendar-times', 'danger', 'cancel', 'Cancelar') + 
                   baseBtn('edit', 'info', 'edit') + 
                   baseBtn('info-circle', 'secondary', 'details');
        }
        
        return baseBtn('user-plus', 'primary', 'occupy', 'Ocupar') + 
               baseBtn('calendar-plus', 'warning', 'reserve', 'Reservar') + 
               baseBtn('edit', 'info', 'edit') + 
               baseBtn('info-circle', 'secondary', 'details');
    }

    static updateStatistics(stats) {
        $('.header-badges').html(`
            <span class="badge bg-danger" title="Mesas ocupadas">
                <i class="fas fa-user-clock"></i> ${stats.ocupadas || 0}
            </span>
            <span class="badge bg-warning" title="Mesas reservadas">
                <i class="fas fa-calendar-check"></i> ${stats.reservadas || 0}
            </span>
            <span class="badge bg-success" title="Mesas livres">
                <i class="fas fa-check-circle"></i> ${stats.livres || 0}
            </span>
        `);
    }

    static filterTables(searchTerm) {
        const term = searchTerm.toLowerCase().trim();
        
        $('.table-item').each(function() {
            const $table = $(this);
            const textContent = $table.text().toLowerCase();
            $table.toggle(textContent.includes(term));
        });
    }

    // =============================================
    // TABLE ACTIONS
    // =============================================

    static async freeTable(tableId) {
        if (!await this.confirmAction('Liberar esta mesa? O cliente será desvinculado.')) return;
        
        try {
            await $.ajax({
                url: `${this.config.apiUrl}/${tableId}/free`,
                method: 'POST',
                headers: { 'X-CSRF-Token': this.config.csrfToken }
            });
            
            this.showSuccess('Mesa liberada com sucesso!');
            this.loadTables();
        } catch (error) {
            console.error('Erro ao liberar mesa:', error);
            this.showError('Erro ao liberar mesa. Tente novamente.');
        }
    }

    static async confirmReservation(tableId) {
        if (!await this.confirmAction('Confirmar reserva e ocupar esta mesa?')) return;
        
        try {
            await $.ajax({
                url: `${this.config.apiUrl}/${tableId}/confirm`,
                method: 'POST',
                headers: { 'X-CSRF-Token': this.config.csrfToken }
            });
            
            this.showSuccess('Reserva confirmada e mesa ocupada!');
            this.loadTables();
        } catch (error) {
            console.error('Erro ao confirmar reserva:', error);
            this.showError('Erro ao confirmar reserva. Tente novamente.');
        }
    }

    static async cancelReservation(tableId) {
        if (!await this.confirmAction('Cancelar esta reserva?')) return;
        
        try {
            await $.ajax({
                url: `${this.config.apiUrl}/${tableId}/cancel`,
                method: 'POST',
                headers: { 'X-CSRF-Token': this.config.csrfToken }
            });
            
            this.showSuccess('Reserva cancelada com sucesso!');
            this.loadTables();
        } catch (error) {
            console.error('Erro ao cancelar reserva:', error);
            this.showError('Erro ao cancelar reserva. Tente novamente.');
        }
    }

    static exportTables() {
        window.open(`${this.config.apiUrl}/export?csrf_token=${encodeURIComponent(this.config.csrfToken)}`, '_blank');
    }

    // =============================================
    // MODAL FUNCTIONS
    // =============================================

    static showAddTableModal() {
        this.showModal({
            title: 'Adicionar Nova Mesa',
            body: this.getAddTableForm(),
            submitText: 'Adicionar',
            onSubmit: (formData) => this.addTable(formData)
        });
    }

    static showOccupyModal(tableId) {
        this.showModal({
            title: 'Ocupar Mesa',
            body: this.getOccupyForm(),
            submitText: 'Ocupar',
            onSubmit: (formData) => this.occupyTable(tableId, formData)
        });
    }

    static showReserveModal(tableId) {
        this.showModal({
            title: 'Reservar Mesa',
            body: this.getReserveForm(),
            submitText: 'Reservar',
            onSubmit: (formData) => this.reserveTable(tableId, formData)
        });
    }

    static showEditModal(tableId) {
        // Carrega dados da mesa antes de mostrar o modal
        $.ajax({
            url: `${this.config.apiUrl}/${tableId}`,
            method: 'GET',
            headers: { 'X-CSRF-Token': this.config.csrfToken },
            success: (data) => {
                this.showModal({
                    title: `Editar Mesa #${data.numero}`,
                    body: this.getEditForm(data),
                    submitText: 'Salvar',
                    onSubmit: (formData) => this.updateTable(tableId, formData)
                });
            },
            error: (error) => {
                console.error('Erro ao carregar dados da mesa:', error);
                this.showError('Erro ao carregar dados da mesa.');
            }
        });
    }

    static showTableDetails(tableId) {
        $.ajax({
            url: `${this.config.apiUrl}/${tableId}`,
            method: 'GET',
            headers: { 'X-CSRF-Token': this.config.csrfToken },
            success: (data) => {
                this.showModal({
                    title: `Detalhes da Mesa #${data.numero}`,
                    body: this.getDetailsContent(data),
                    submitText: null, // Sem botão de submit
                    size: 'lg'
                });
            },
            error: (error) => {
                console.error('Erro ao carregar detalhes:', error);
                this.showError('Erro ao carregar detalhes da mesa.');
            }
        });
    }

    static showModal(options) {
        const modalId = 'modal-' + Math.random().toString(36).substr(2, 9);
        const sizeClass = options.size ? `modal-${options.size}` : '';
        
        const modalHTML = `
            <div class="modal fade" id="${modalId}" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog ${sizeClass}" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">${options.title}</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            ${options.body}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
                            ${options.submitText ? `
                                <button type="button" class="btn btn-primary" id="${modalId}-submit">
                                    ${options.submitText}
                                </button>
                            ` : ''}
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Adiciona ao container de modais
        $(this.config.modalContainer).html(modalHTML);
        
        // Mostra o modal
        $(`#${modalId}`).modal('show');
        
        // Configura o submit se houver
        if (options.submitText && options.onSubmit) {
            $(`#${modalId}-submit`).on('click', () => {
                const formData = this.getFormData(`#${modalId} form`);
                options.onSubmit(formData);
                $(`#${modalId}`).modal('hide');
            });
        }
        
        // Remove o modal do DOM quando fechado
        $(`#${modalId}`).on('hidden.bs.modal', () => {
            $(`#${modalId}`).remove();
        });
    }

    // =============================================
    // FORM TEMPLATES
    // =============================================

    static getAddTableForm() {
        return `
            <form id="add-table-form">
                <div class="form-group">
                    <label for="table-number">Número da Mesa</label>
                    <input type="number" class="form-control" id="table-number" required min="1">
                </div>
                
                <div class="form-group">
                    <label for="table-capacity">Capacidade</label>
                    <input type="number" class="form-control" id="table-capacity" required min="1" value="4">
                </div>
                
                <div class="form-group">
                    <label for="table-location">Localização</label>
                    <input type="text" class="form-control" id="table-location" placeholder="Ex: Varanda, Salão Principal">
                </div>
                
                <div class="form-group">
                    <label for="table-description">Descrição (Opcional)</label>
                    <textarea class="form-control" id="table-description" rows="2"></textarea>
                </div>
                
                <input type="hidden" name="csrf_token" value="${this.config.csrfToken}">
            </form>
        `;
    }

    static getOccupyForm() {
        return `
            <form id="occupy-table-form">
                <div class="form-group">
                    <label for="client-name">Nome do Cliente</label>
                    <input type="text" class="form-control" id="client-name" required>
                </div>
                
                <div class="form-group">
                    <label for="client-phone">Telefone (Opcional)</label>
                    <input type="tel" class="form-control" id="client-phone">
                </div>
                
                <div class="form-group">
                    <label for="party-size">Número de Pessoas</label>
                    <input type="number" class="form-control" id="party-size" required min="1" value="2">
                </div>
                
                <div class="form-group">
                    <label for="notes">Observações (Opcional)</label>
                    <textarea class="form-control" id="notes" rows="2"></textarea>
                </div>
                
                <input type="hidden" name="csrf_token" value="${this.config.csrfToken}">
            </form>
        `;
    }

    static getReserveForm() {
        return `
            <form id="reserve-table-form">
                <div class="form-group">
                    <label for="res-client-name">Nome do Cliente</label>
                    <input type="text" class="form-control" id="res-client-name" required>
                </div>
                
                <div class="form-group">
                    <label for="res-client-phone">Telefone</label>
                    <input type="tel" class="form-control" id="res-client-phone" required>
                </div>
                
                <div class="form-group">
                    <label for="reservation-date">Data</label>
                    <input type="date" class="form-control" id="reservation-date" required 
                           min="${new Date().toISOString().split('T')[0]}">
                </div>
                
                <div class="form-group">
                    <label for="reservation-time">Hora</label>
                    <input type="time" class="form-control" id="reservation-time" required>
                </div>
                
                <div class="form-group">
                    <label for="res-party-size">Número de Pessoas</label>
                    <input type="number" class="form-control" id="res-party-size" required min="1" value="2">
                </div>
                
                <div class="form-group">
                    <label for="res-notes">Observações (Opcional)</label>
                    <textarea class="form-control" id="res-notes" rows="2"></textarea>
                </div>
                
                <input type="hidden" name="csrf_token" value="${this.config.csrfToken}">
            </form>
        `;
    }

    static getEditForm(tableData) {
        return `
            <form id="edit-table-form">
                <div class="form-group">
                    <label for="edit-table-number">Número da Mesa</label>
                    <input type="number" class="form-control" id="edit-table-number" 
                           value="${tableData.numero}" required min="1">
                </div>
                
                <div class="form-group">
                    <label for="edit-table-capacity">Capacidade</label>
                    <input type="number" class="form-control" id="edit-table-capacity" 
                           value="${tableData.capacidade}" required min="1">
                </div>
                
                <div class="form-group">
                    <label for="edit-table-location">Localização</label>
                    <input type="text" class="form-control" id="edit-table-location" 
                           value="${tableData.localizacao || ''}" placeholder="Ex: Varanda, Salão Principal">
                </div>
                
                <div class="form-group">
                    <label for="edit-table-description">Descrição</label>
                    <textarea class="form-control" id="edit-table-description" rows="2">${tableData.descricao || ''}</textarea>
                </div>
                
                <div class="form-group form-check">
                    <input type="checkbox" class="form-check-input" id="edit-table-active" 
                           ${tableData.ativa ? 'checked' : ''}>
                    <label class="form-check-label" for="edit-table-active">Mesa ativa</label>
                </div>
                
                <input type="hidden" name="csrf_token" value="${this.config.csrfToken}">
            </form>
        `;
    }

    static getDetailsContent(tableData) {
        const statusMap = {
            'livre': ['Livres', 'success'],
            'ocupada': ['Ocupadas', 'danger'],
            'reservada': ['Reservadas', 'warning']
        };
        
        const [statusText, statusClass] = statusMap[tableData.status] || ['Desconhecido', 'secondary'];
        const timeField = tableData.status === 'ocupada' ? tableData.hora_ocupacao : tableData.hora_reserva;
        
        return `
            <div class="table-details">
                <div class="detail-header">
                    <span class="badge bg-${statusClass}">${statusText}</span>
                    <h4>Mesa #${tableData.numero}</h4>
                </div>
                
                <div class="detail-section">
                    <h5><i class="fas fa-info-circle"></i> Informações Básicas</h5>
                    <div class="detail-row">
                        <span class="detail-label">Capacidade:</span>
                        <span class="detail-value">${tableData.capacidade} pessoas</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Localização:</span>
                        <span class="detail-value">${tableData.localizacao || 'Não especificada'}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Status:</span>
                        <span class="detail-value">${this.capitalizeFirstLetter(tableData.status)}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Ativa:</span>
                        <span class="detail-value">${tableData.ativa ? 'Sim' : 'Não'}</span>
                    </div>
                </div>
                
                ${tableData.status !== 'livre' ? `
                    <div class="detail-section">
                        <h5><i class="fas fa-user-clock"></i> ${tableData.status === 'ocupada' ? 'Ocupação' : 'Reserva'}</h5>
                        <div class="detail-row">
                            <span class="detail-label">Cliente:</span>
                            <span class="detail-value">${tableData.cliente_nome || 'Sem nome'}</span>
                        </div>
                        ${tableData.cliente_telefone ? `
                            <div class="detail-row">
                                <span class="detail-label">Telefone:</span>
                                <span class="detail-value">${tableData.cliente_telefone}</span>
                            </div>
                        ` : ''}
                        <div class="detail-row">
                            <span class="detail-label">Horário:</span>
                            <span class="detail-value">${this.formatDateTime(timeField)}</span>
                        </div>
                        ${tableData.observacoes ? `
                            <div class="detail-row">
                                <span class="detail-label">Observações:</span>
                                <span class="detail-value">${tableData.observacoes}</span>
                            </div>
                        ` : ''}
                    </div>
                ` : ''}
                
                ${tableData.descricao ? `
                    <div class="detail-section">
                        <h5><i class="fas fa-align-left"></i> Descrição</h5>
                        <p>${tableData.descricao}</p>
                    </div>
                ` : ''}
                
                <div class="detail-section">
                    <h5><i class="fas fa-history"></i> Histórico</h5>
                    <p>Mesa criada em ${this.formatDateTime(tableData.data_criacao)}</p>
                    ${tableData.data_atualizacao ? `
                        <p>Última atualização em ${this.formatDateTime(tableData.data_atualizacao)}</p>
                    ` : ''}
                </div>
            </div>
        `;
    }

    // =============================================
    // FORM HANDLERS
    // =============================================

    static async addTable(formData) {
        try {
            await $.ajax({
                url: this.config.apiUrl,
                method: 'POST',
                headers: { 'X-CSRF-Token': this.config.csrfToken },
                data: formData
            });
            
            this.showSuccess('Mesa adicionada com sucesso!');
            this.loadTables();
        } catch (error) {
            console.error('Erro ao adicionar mesa:', error);
            this.showError('Erro ao adicionar mesa. Verifique os dados e tente novamente.');
        }
    }

    static async occupyTable(tableId, formData) {
        try {
            await $.ajax({
                url: `${this.config.apiUrl}/${tableId}/occupy`,
                method: 'POST',
                headers: { 'X-CSRF-Token': this.config.csrfToken },
                data: formData
            });
            
            this.showSuccess('Mesa ocupada com sucesso!');
            this.loadTables();
        } catch (error) {
            console.error('Erro ao ocupar mesa:', error);
            this.showError('Erro ao ocupar mesa. Verifique os dados e tente novamente.');
        }
    }

    static async reserveTable(tableId, formData) {
        try {
            await $.ajax({
                url: `${this.config.apiUrl}/${tableId}/reserve`,
                method: 'POST',
                headers: { 'X-CSRF-Token': this.config.csrfToken },
                data: formData
            });
            
            this.showSuccess('Mesa reservada com sucesso!');
            this.loadTables();
        } catch (error) {
            console.error('Erro ao reservar mesa:', error);
            this.showError('Erro ao reservar mesa. Verifique os dados e tente novamente.');
        }
    }

    static async updateTable(tableId, formData) {
        try {
            await $.ajax({
                url: `${this.config.apiUrl}/${tableId}`,
                method: 'PUT',
                headers: { 'X-CSRF-Token': this.config.csrfToken },
                data: formData
            });
            
            this.showSuccess('Mesa atualizada com sucesso!');
            this.loadTables();
        } catch (error) {
            console.error('Erro ao atualizar mesa:', error);
            this.showError('Erro ao atualizar mesa. Verifique os dados e tente novamente.');
        }
    }

    // =============================================
    // UTILITY FUNCTIONS
    // =============================================

    static getFormData(formSelector) {
        const formData = {};
        $(formSelector).find('input, textarea, select').each(function() {
            const $el = $(this);
            const type = $el.attr('type');
            
            if (type === 'checkbox') {
                formData[$el.attr('id')] = $el.prop('checked');
            } else if (type !== 'button' && type !== 'submit') {
                formData[$el.attr('id')] = $el.val();
            }
        });
        
        return formData;
    }

    static async confirmAction(message) {
        return new Promise((resolve) => {
            // Implementação simplificada - pode ser substituída por um modal de confirmação personalizado
            resolve(confirm(message));
        });
    }

    static showLoading() {
        // Implementação básica - pode ser melhorada com um spinner overlay
        $('.tables-grid').addClass('loading');
    }

    static hideLoading() {
        $('.tables-grid').removeClass('loading');
    }

    static showSuccess(message) {
        const notificationId = 'notif-' + Math.random().toString(36).substr(2, 9);
        const notification = `
            <div class="notification success" id="${notificationId}">
                <i class="fas fa-check-circle"></i>
                <span>${message}</span>
                <button class="close-notification">&times;</button>
            </div>
        `;
        
        $(this.config.notificationContainer).append(notification);
        
        // Remove após 5 segundos
        setTimeout(() => $(`#${notificationId}`).fadeOut(() => $(this).remove()), 5000);
        
        // Permite fechar manualmente
        $(`#${notificationId} .close-notification`).on('click', function() {
            $(this).parent().remove();
        });
    }

    static showError(message) {
        const notificationId = 'notif-' + Math.random().toString(36).substr(2, 9);
        const notification = `
            <div class="notification error" id="${notificationId}">
                <i class="fas fa-exclamation-circle"></i>
                <span>${message}</span>
                <button class="close-notification">&times;</button>
            </div>
        `;
        
        $(this.config.notificationContainer).append(notification);
        
        // Remove após 5 segundos
        setTimeout(() => $(`#${notificationId}`).fadeOut(() => $(this).remove()), 5000);
        
        // Permite fechar manualmente
        $(`#${notificationId} .close-notification`).on('click', function() {
            $(this).parent().remove();
        });
    }

    static capitalizeFirstLetter(string) {
        return string ? string.charAt(0).toUpperCase() + string.slice(1) : '';
    }

    static formatTime(timeString) {
        if (!timeString) return '';
        const date = new Date(timeString);
        return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }

    static formatDateTime(dateTimeString) {
        if (!dateTimeString) return '';
        const date = new Date(dateTimeString);
        return date.toLocaleString('pt-BR');
    }
}

// Export para uso global
window.Mesas = Mesas;
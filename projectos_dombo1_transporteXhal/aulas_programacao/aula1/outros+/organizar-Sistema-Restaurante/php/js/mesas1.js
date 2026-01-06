/**
 * Sistema de Gestão de Mesas
 * 
 * @file mesas.js
 * @version 1.0.0
 */

class Mesas {
    static config = {
        apiUrl: '/api/mesas',
        csrfToken: ''
    };

    static init(config) {
        Object.assign(this.config, config);
        this.setupEventListeners();
        this.loadTables();
    }

    static setupEventListeners() {
        // Botão de atualizar
        $('#refreshTablesBtn, #addFirstTableBtn').on('click', () => this.loadTables());
        
        // Botão de adicionar mesa
        $('#addTableBtn').on('click', () => this.showAddTableModal());
        
        // Busca de mesas
        $('#tableSearch').on('input', (e) => this.filterTables(e.target.value));
        
        // Delegação de eventos para botões dinâmicos
        $('.tables-grid').on('click', '.btn-free-table', (e) => this.freeTable(e));
        $('.tables-grid').on('click', '.btn-occupy-table', (e) => this.occupyTable(e));
        $('.tables-grid').on('click', '.btn-reserve-table', (e) => this.reserveTable(e));
        $('.tables-grid').on('click', '.btn-confirm-reservation', (e) => this.confirmReservation(e));
        $('.tables-grid').on('click', '.btn-cancel-reservation', (e) => this.cancelReservation(e));
        $('.tables-grid').on('click', '.btn-edit-table', (e) => this.editTable(e));
        $('.tables-grid').on('click', '.btn-table-details', (e) => this.showTableDetails(e));
        
        // Exportar dados
        $('#exportTablesBtn').on('click', () => this.exportTables());
    }

    static loadTables() {
        $.ajax({
            url: this.config.apiUrl,
            method: 'GET',
            headers: {
                'X-CSRF-Token': this.config.csrfToken
            },
            dataType: 'json',
            beforeSend: () => {
                $('.tables-grid').html('<div class="empty-state"><i class="fas fa-spinner fa-spin"></i><p>Carregando mesas...</p></div>');
            },
            success: (data) => {
                this.renderTables(data.mesas);
                this.updateStatistics(data.estatisticas);
            },
            error: (xhr) => {
                console.error('Erro ao carregar mesas:', xhr);
                this.showError('Erro ao carregar mesas. Tente novamente.');
            }
        });
    }

    static renderTables(mesas) {
        if (mesas.length === 0) {
            $('.tables-grid').html(`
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

        let html = '';
        mesas.forEach(mesa => {
            html += `
                <div class="table-item status-${mesa.status}" data-id="${mesa.id}">
                    <div class="table-header">
                        <div class="table-number">${mesa.numero}</div>
                        <div class="table-status-badge">${this.capitalizeFirstLetter(mesa.status)}</div>
                    </div>
                    
                    <div class="table-info">
                        ${mesa.status !== 'livre' ? `
                            <div class="table-client-info">
                                <i class="fas fa-user"></i>
                                <span>${mesa.cliente_nome || 'Sem nome'}</span>
                            </div>
                            <div class="table-time-info">
                                <i class="far fa-clock"></i>
                                <span>${this.formatTime(mesa.hora_ocupacao || mesa.hora_reserva)}</span>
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
                        ${mesa.status === 'ocupada' ? `
                            <button class="btn btn-sm btn-success btn-free-table" data-table="${mesa.id}">
                                <i class="fas fa-door-open"></i>
                            </button>
                        ` : mesa.status === 'reservada' ? `
                            <button class="btn btn-sm btn-success btn-confirm-reservation" data-table="${mesa.id}">
                                <i class="fas fa-user-check"></i>
                            </button>
                            <button class="btn btn-sm btn-danger btn-cancel-reservation" data-table="${mesa.id}">
                                <i class="fas fa-calendar-times"></i>
                            </button>
                        ` : `
                            <button class="btn btn-sm btn-primary btn-occupy-table" data-table="${mesa.id}">
                                <i class="fas fa-user-plus"></i>
                            </button>
                            <button class="btn btn-sm btn-warning btn-reserve-table" data-table="${mesa.id}">
                                <i class="fas fa-calendar-plus"></i>
                            </button>
                        `}
                        
                        <button class="btn btn-sm btn-info btn-edit-table" data-table="${mesa.id}">
                            <i class="fas fa-edit"></i>
                        </button>
                        
                        <button class="btn btn-sm btn-secondary btn-table-details" data-table="${mesa.id}">
                            <i class="fas fa-info-circle"></i>
                        </button>
                    </div>
                </div>
            `;
        });

        $('.tables-grid').html(html);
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
        const term = searchTerm.toLowerCase();
        $('.table-item').each(function() {
            const $table = $(this);
            const tableNumber = $table.find('.table-number').text().toLowerCase();
            const tableLocation = $table.find('.table-meta span:last-child').text().toLowerCase();
            const tableClient = $table.find('.table-client-info span').text().toLowerCase();
            
            if (tableNumber.includes(term) || tableLocation.includes(term) || tableClient.includes(term)) {
                $table.show();
            } else {
                $table.hide();
            }
        });
    }

    static freeTable(e) {
        const tableId = $(e.currentTarget).data('table');
        if (!confirm('Liberar esta mesa? O cliente será desvinculado.')) return;
        
        $.ajax({
            url: `${this.config.apiUrl}/${tableId}/free`,
            method: 'POST',
            headers: {
                'X-CSRF-Token': this.config.csrfToken
            },
            success: () => {
                this.loadTables();
                this.showSuccess('Mesa liberada com sucesso!');
            },
            error: (xhr) => {
                console.error('Erro ao liberar mesa:', xhr);
                this.showError('Erro ao liberar mesa. Tente novamente.');
            }
        });
    }

    static occupyTable(e) {
        const tableId = $(e.currentTarget).data('table');
        this.showOccupyModal(tableId);
    }

    static reserveTable(e) {
        const tableId = $(e.currentTarget).data('table');
        this.showReserveModal(tableId);
    }

    static confirmReservation(e) {
        const tableId = $(e.currentTarget).data('table');
        if (!confirm('Confirmar reserva e ocupar esta mesa?')) return;
        
        $.ajax({
            url: `${this.config.apiUrl}/${tableId}/confirm`,
            method: 'POST',
            headers: {
                'X-CSRF-Token': this.config.csrfToken
            },
            success: () => {
                this.loadTables();
                this.showSuccess('Reserva confirmada e mesa ocupada!');
            },
            error: (xhr) => {
                console.error('Erro ao confirmar reserva:', xhr);
                this.showError('Erro ao confirmar reserva. Tente novamente.');
            }
        });
    }

    static cancelReservation(e) {
        const tableId = $(e.currentTarget).data('table');
        if (!confirm('Cancelar esta reserva?')) return;
        
        $.ajax({
            url: `${this.config.apiUrl}/${tableId}/cancel`,
            method: 'POST',
            headers: {
                'X-CSRF-Token': this.config.csrfToken
            },
            success: () => {
                this.loadTables();
                this.showSuccess('Reserva cancelada com sucesso!');
            },
            error: (xhr) => {
                console.error('Erro ao cancelar reserva:', xhr);
                this.showError('Erro ao cancelar reserva. Tente novamente.');
            }
        });
    }

    static editTable(e) {
        const tableId = $(e.currentTarget).data('table');
        this.showEditModal(tableId);
    }

    static showTableDetails(e) {
        const tableId = $(e.currentTarget).data('table');
        
        $.ajax({
            url: `${this.config.apiUrl}/${tableId}`,
            method: 'GET',
            headers: {
                'X-CSRF-Token': this.config.csrfToken
            },
            success: (data) => {
                this.showDetailsModal(data);
            },
            error: (xhr) => {
                console.error('Erro ao carregar detalhes:', xhr);
                this.showError('Erro ao carregar detalhes da mesa.');
            }
        });
    }

    static exportTables() {
        window.open(`${this.config.apiUrl}/export`, '_blank');
    }

    static showAddTableModal() {
        // Implementação do modal de adicionar mesa
        alert('Funcionalidade de adicionar mesa será implementada aqui');
    }

    static showOccupyModal(tableId) {
        // Implementação do modal de ocupar mesa
        alert(`Funcionalidade de ocupar mesa ${tableId} será implementada aqui`);
    }

    static showReserveModal(tableId) {
        // Implementação do modal de reservar mesa
        alert(`Funcionalidade de reservar mesa ${tableId} será implementada aqui`);
    }

    static showEditModal(tableId) {
        // Implementação do modal de editar mesa
        alert(`Funcionalidade de editar mesa ${tableId} será implementada aqui`);
    }

    static showDetailsModal(tableData) {
        // Implementação do modal de detalhes
        alert(`Detalhes da mesa ${tableData.numero}:\n\n${JSON.stringify(tableData, null, 2)}`);
    }

    static showSuccess(message) {
        // Implementação de notificação de sucesso
        alert(`Sucesso: ${message}`);
    }

    static showError(message) {
        // Implementação de notificação de erro
        alert(`Erro: ${message}`);
    }

    static capitalizeFirstLetter(string) {
        return string.charAt(0).toUpperCase() + string.slice(1);
    }

    static formatTime(timeString) {
        if (!timeString) return '';
        const date = new Date(timeString);
        return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }
}

// Export para uso global
window.Mesas = Mesas;
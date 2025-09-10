    document.addEventListener('DOMContentLoaded', function() {
        const tabs = document.querySelectorAll('.content-btn');

        tabs.forEach(tab => {
            tab.addEventListener('click', function(event) {
                event.preventDefault();
                
                // Remove a classe 'show' de todos os conteúdos
                document.querySelectorAll('.content').forEach(content => {
                    content.classList.remove('show');
                });
                
                // Obtém o ID do conteúdo a ser mostrado
                const contentId = this.getAttribute('content-id');
                
                // Adiciona a classe 'show' apenas ao conteúdo correspondente
                const targetContent = document.getElementById(contentId);
                if (targetContent) {
                    targetContent.classList.add('show');
                    
                    // Atualiza o indicador ativo (opcional)
                    tabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                } else {
                    console.error('Conteúdo não encontrado:', contentId);
                }
            });
        });

        // Ativa a aba inicial (opcional)
        // document.querySelector('.content-btn[content-id="listar-esportes"]').click();
    });
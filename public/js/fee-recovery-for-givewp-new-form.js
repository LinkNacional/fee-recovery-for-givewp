document.addEventListener('DOMContentLoaded', function () {
    // Variáveis com valores do PHP
    const feeValue = parseFloat(varsPhp.feeValue)
    const feeValuePercent = parseFloat(varsPhp.feeValuePercent)

    // Moeda do formulario. Na Form 3.0 nao existe input[name="currency"]: a
    // moeda vive no estado do React. Ler sem guarda derrubava o script inteiro
    // (TypeError em .value), e por isso nem o ## nem o resumo eram atualizados.
    function moedaAtual() {
        const campo = document.querySelector('input[name="currency"], select[name="currency"]')
        const valor = campo && campo.value ? campo.value.trim() : ''

        // Aceita codigo ISO (BRL) e simbolo (R$).
        if (/^[A-Za-z]{3}$/.test(valor)) {
            return valor.toUpperCase()
        }

        return 'BRL'
    }

    // Formata o valor da taxa na moeda do formulario.
    function formatarTaxa(amountValue) {
        const feeRecoveryValue = amountValue * feeValuePercent + feeValue

        return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: moedaAtual() }).format(feeRecoveryValue)
    }

    // Valor base da doacao. O hidden name="amount" e a fonte oficial; os outros
    // seletores cobrem templates/etapas em que ele ainda nao foi montado.
    function valorDaDoacao() {
        const seletores = ['input[name="amount"]', '#amount-custom', 'input[name="amount-custom"]', '#give-amount']

        for (const seletor of seletores) {
            const campo = document.querySelector(seletor)
            if (!campo || campo.value === '') {
                continue
            }

            const valor = parseFloat(String(campo.value).replace(',', '.'))
            if (!isNaN(valor)) {
                return valor
            }
        }

        return null
    }

    // Raiz do texto do checkbox. A classe do NodeWrapper muda de template para
    // template, entao o fallback sobe a partir do proprio input.
    function raizDoCheckbox() {
        const input = document.querySelector('input[name="lkn_fee_recovery_enabled"]')
        if (!input) {
            return null
        }

        return input.closest('.givewp-fields-checkbox-lkn_fee_recovery_enabled') ||
            input.closest('label') ||
            input.parentElement
    }

    // Texto original de cada no, para nao acumular substituicoes.
    const textosOriginais = new WeakMap()

    // Troca o ## do texto do checkbox pelo valor da taxa, em qualquer no de
    // texto (span, div, strong, texto solto). Nao usa innerHTML: o input
    // dentro do label continua intacto.
    function atualizarLabelTaxa() {
        const raiz = raizDoCheckbox()
        if (!raiz) {
            return
        }

        const amountValue = valorDaDoacao()
        if (amountValue === null) {
            return
        }

        const taxaLegivel = formatarTaxa(amountValue)
        const walker = document.createTreeWalker(raiz, NodeFilter.SHOW_TEXT, null)
        let no = walker.nextNode()

        while (no) {
            let base = textosOriginais.get(no)

            if (base === undefined) {
                if (no.nodeValue.indexOf('##') === -1) {
                    no = walker.nextNode()
                    continue
                }

                base = no.nodeValue
                textosOriginais.set(no, base)
            }

            const novo = base.replaceAll('##', taxaLegivel)
            if (no.nodeValue !== novo) {
                no.nodeValue = novo
            }

            no = walker.nextNode()
        }
    }

    // O valor pode mudar por botoes de valor, digitacao ou re-render do React.
    function observarLabelTaxa() {
        const aplicar = () => atualizarLabelTaxa()

        document.addEventListener('input', aplicar, true)
        document.addEventListener('change', aplicar, true)
        document.addEventListener('click', aplicar, true)

        const observer = new MutationObserver(aplicar)
        const alvo = document.querySelector('.givewp-donation-form') || document.body
        observer.observe(alvo, { childList: true, subtree: true, characterData: true })
    }

    // Função para atualizar o valor da taxa de recuperação
    function atualizarTaxaDeRecuperacao() {
        const feeRecoveryElement = document.querySelector('#fee-recovery .givewp-elements-donationSummary__list__item__value')

        if (feeRecoveryElement) {
            const amountValue = valorDaDoacao()
            if (amountValue === null) {
                return
            }

            const feeRecoveryValue = (amountValue * feeValuePercent + feeValue).toFixed(2)

            feeRecoveryElement.textContent = new Intl.NumberFormat('pt-BR', {
                style: 'currency',
                currency: moedaAtual()
            }).format(feeRecoveryValue)
        }
    }

    // Função para atualizar os textos dos elementos de doação
    function atualizarTextos(checked) {
        const elements = document.querySelectorAll('.givewp-elements-donationSummary__list__item__value')
        const amountValue = valorDaDoacao()

        if (elements.length > 0 && amountValue !== null) {
            const lastElement = elements[elements.length - 1]
            const newAmount = checked
                ? (amountValue + (amountValue * feeValuePercent + feeValue)).toFixed(2)
                : amountValue.toFixed(2)

            lastElement.textContent = new Intl.NumberFormat('pt-BR', {
                style: 'currency',
                currency: moedaAtual()
            }).format(newAmount)

            atualizarTaxaDeRecuperacao()
            atualizarLabelTaxa()
        }
    }

    // Função para adicionar um novo item na lista de doações
    function adicionarElementoTaxaDeRecuperacao() {
        const list = document.querySelector('.givewp-elements-donationSummary__list')
        const amountValue = valorDaDoacao()

        if (list && amountValue !== null) {
            const novoItem = document.createElement('li')
            const feeTotal = new Intl.NumberFormat('pt-BR', {
                style: 'currency',
                currency: moedaAtual()
            }).format((amountValue * feeValuePercent + feeValue).toFixed(2))
            let feeText = ''
            let feePorcentText = ''
            let feeDescriptionText = 'Sem taxa de recuperação'
            if (feeValue && feeValue > 0 || feeValuePercent && feeValuePercent > 0) {
                if (feeValue && feeValue > 0) {
                    if (feeValuePercent && feeValuePercent > 0) {
                        feeText = `+ valor fixo de ${feeValue}`
                    } else {
                        feeText = `valor fixo de ${feeValue}`
                    }
                }

                if (feeValuePercent && feeValuePercent > 0) {
                    feePorcentText = `${feeValuePercent * 100}% valor do pagamento`
                }

                if (feePorcentText === '') {
                    feeDescriptionText = `Taxa de recuperação (${feeText})`
                } else if (feeText === '') {
                    feeDescriptionText = `Taxa de recuperação (${feePorcentText})`
                } else {
                    feeDescriptionText = `Taxa de recuperação (${feePorcentText} ${feeText})`
                }

            }

            novoItem.id = 'fee-recovery'
            novoItem.className = 'givewp-elements-donationSummary__list__item'
            novoItem.innerHTML = `
                <div class="givewp-elements-donationSummary__list__item">
                    <div class="givewp-elements-donationSummary__list__item__label">${feeDescriptionText}</div>
                    <div class="givewp-elements-donationSummary__list__item__value">${feeTotal}</div>
                </div>
            `
            novoItem.style.display = 'none'

            const items = list.querySelectorAll('.givewp-elements-donationSummary__list__item')
            list.insertBefore(novoItem, items[1] || null)
        }
    }

    // Função para inicializar as atualizações e adicionar o elemento de taxa de recuperação
    function inicializar() {
        adicionarElementoTaxaDeRecuperacao()
    }

    // Inicializa ao carregar o DOM
    inicializar()
    atualizarLabelTaxa()
    observarLabelTaxa()

    // Listener para o checkbox de recuperação de taxa
    const checkbox = document.querySelector("input[name='lkn_fee_recovery_enabled']")
    if (checkbox) {
        checkbox.addEventListener('click', () => {
            const info = document.querySelector('#fee-recovery')
            if (info) {
                if (checkbox.checked) {
                    info.style.display = 'block'
                    checkbox.value = true
                    atualizarTextos(true)
                } else {
                    info.style.display = 'none'
                    checkbox.value = false
                    atualizarTextos(false)
                }
            }
        })

        const hiddenInput = document.querySelector('input[name="amount"]')
        const amountCustom = document.querySelector("input[name='amount-custom']")
        if (hiddenInput && amountCustom) {
            amountCustom.addEventListener('change', () => {
                const info = document.querySelector('#fee-recovery')
                if (info) {
                    if (checkbox.checked) {
                        info.style.display = 'block'
                        checkbox.value = true
                        atualizarTextos(true)
                    } else {
                        info.style.display = 'none'
                        checkbox.value = false
                        atualizarTextos(false)
                    }
                }
            })
        }
    }

    // Compatibilidade com o multi-steps
    const formElement = document.querySelector('.givewp-donation-form__steps-body');
    if (formElement) {
        const observer = new MutationObserver((mutationsList) => {
            mutationsList.forEach((mutation) => {
                if (mutation.type === 'childList') {
                    if (!window.checkboxInput) {
                        window.checkboxInput = document.querySelector("input[name='lkn_fee_recovery_enabled']")
                        if (window.checkboxInput) {
                            window.checkboxInput.addEventListener('click', () => {
                                if (window.checkboxInput.checked) {
                                    window.lknFeeCheckbox = true
                                } else {
                                    window.lknFeeCheckbox = false
                                }
                            })
                        }
                    }

                    if (!window.listValues) {
                        window.listValues = document.querySelector('.givewp-elements-donationSummary__list__item__value')

                        if (window.listValues && window.lknFeeCheckbox) {
                            adicionarElementoTaxaDeRecuperacao()
                            atualizarTextos(true)
                            const info = document.querySelector('#fee-recovery')
                            if (info) {
                                info.style.display = 'block'
                            }
                            window.testeTentativas = true
                        }
                    } else {
                        window.listValues = document.querySelector('.givewp-elements-donationSummary__list__item__value')
                        const info = document.querySelector('#fee-recovery')
                        if (window.listValues && !info) {
                            window.listValues = false
                        }
                    }
                }
            });
        });

        observer.observe(formElement, { childList: true, subtree: true });
    }
})

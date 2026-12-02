document.addEventListener('DOMContentLoaded', function () {
    // Variáveis com valores do PHP
    const feeValue = parseFloat(varsPhp.feeValue)
    const feeValuePercent = parseFloat(varsPhp.feeValuePercent)

    // Formata o valor da taxa na moeda do formulario.
    function formatarTaxa(amountValue) {
        const currencyInput = document.querySelector('input[name="currency"]')
        const currency = currencyInput ? currencyInput.value : 'BRL'
        const feeRecoveryValue = amountValue * feeValuePercent + feeValue

        return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: currency }).format(feeRecoveryValue)
    }

    // Troca o ## do texto do checkbox pelo valor da taxa. O texto original eh
    // preservado em data-lkn-template para nao acumular substituicoes.
    function labelDoCheckbox() {
        const wrapper = document.querySelector('.givewp-fields-checkbox-lkn_fee_recovery_enabled')
        if (!wrapper) {
            return null
        }

        // O Give renderiza o texto em .givewp-fields__label-text; o fallback
        // cobre templates que usam outro span.
        return wrapper.querySelector('label .givewp-fields__label-text') || wrapper.querySelector('label span')
    }

    function atualizarLabelTaxa() {
        const label = labelDoCheckbox()
        const hiddenInput = document.querySelector('input[name="amount"]')

        if (!label || !hiddenInput) {
            return
        }

        // O React pode recriar o no; nesse caso o data-attribute se perde e o
        // template volta a ser o texto recem-renderizado (que traz o ##).
        if (!label.dataset.lknTemplate || label.dataset.lknTemplate.indexOf('##') === -1) {
            label.dataset.lknTemplate = label.textContent
        }

        const template = label.dataset.lknTemplate
        const amountValue = parseFloat(hiddenInput.value) || 0
        const taxaLegivel = formatarTaxa(amountValue)

        const texto = template.indexOf('##') !== -1
            ? template.replaceAll('##', taxaLegivel)
            : template

        if (label.textContent !== texto) {
            label.textContent = texto
        }
    }

    // O valor pode mudar por botoes de valor, digitacao ou re-render do React:
    // reaplica sempre que o texto do card mudar de volta para o template.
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
        const hiddenInput = document.querySelector('input[name="amount"]')
        const feeRecoveryElement = document.querySelector('#fee-recovery .givewp-elements-donationSummary__list__item__value')

        if (hiddenInput && feeRecoveryElement) {
            const amountValue = parseFloat(hiddenInput.value)
            const feeRecoveryValue = (amountValue * feeValuePercent + feeValue).toFixed(2)

            const currencySymbol = document.querySelector('input[name="currency"]');
            const feeTotal = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: currencySymbol.value }).format(feeRecoveryValue)

            feeRecoveryElement.textContent = feeTotal
        }
    }

    // Função para atualizar os textos dos elementos de doação
    function atualizarTextos(checked) {
        const elements = document.querySelectorAll('.givewp-elements-donationSummary__list__item__value')
        const hiddenInput = document.querySelector('input[name="amount"]')

        if (elements.length > 0 && hiddenInput) {
            const lastElement = elements[elements.length - 1]
            const amountValue = parseFloat(hiddenInput.value)
            const newAmount = checked
                ? (amountValue + (amountValue * feeValuePercent + feeValue)).toFixed(2)
                : amountValue.toFixed(2)

            const currencySymbol = document.querySelector('input[name="currency"]');
            const feeTotal = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: currencySymbol.value }).format(newAmount)

            lastElement.textContent = feeTotal
            atualizarTaxaDeRecuperacao()
            atualizarLabelTaxa()
        }
    }

    // Função para adicionar um novo item na lista de doações
    function adicionarElementoTaxaDeRecuperacao() {
        const list = document.querySelector('.givewp-elements-donationSummary__list')
        const hiddenInput = document.querySelector('input[name="amount"]')

        if (list && hiddenInput) {
            const amountValue = parseFloat(hiddenInput.value)
            const novoItem = document.createElement('li')
            const currencySymbol = document.querySelector('input[name="currency"]');
            const feeTotal = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: currencySymbol.value }).format((amountValue * feeValuePercent + feeValue).toFixed(2))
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

                        if (listValues && window.lknFeeCheckbox) {
                            const feeValue = parseFloat(varsPhp.feeValue)
                            const feeValuePercent = parseFloat(varsPhp.feeValuePercent)
                            adicionarElementoTaxaDeRecuperacao()
                            atualizarTextos(true)
                            info = document.querySelector('#fee-recovery')
                            info.style.display = 'block'
                            window.testeTentativas = true
                        }
                    } else {
                        listValues = document.querySelector('.givewp-elements-donationSummary__list__item__value')
                        info = document.querySelector('#fee-recovery')
                        if (listValues && !info) {
                            window.listValues = false
                        }
                    }
                }
            });
        });

        observer.observe(formElement, { childList: true, subtree: true });
    }
})

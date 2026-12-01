(function ($) {
  'use strict'

  document.addEventListener('DOMContentLoaded', function () {
    const params = new URLSearchParams(window.location.search)
    const isFeeSection =
      params.get('post_type') === 'give_forms' &&
      params.get('page') === 'give-settings' &&
      params.get('tab') === 'general' &&
      params.get('section') === 'lkn-fee-recovery'

    if (!isFeeSection) return

    const table = document.querySelector('table.form-table.give-setting-tab-body-general')
    if (!table) return

    // 1. Cada linha vira um card
    table.querySelectorAll('tr').forEach(function (tr) {
      tr.classList.add('lkn-fee-card-row')
    })

    // 2. Container do conteúdo
    const container = document.createElement('div')
    container.className = 'lkn-fee-settings-container'
    table.parentNode.insertBefore(container, table)
    container.appendChild(table)

    const submitWrap = document.querySelector('.give-submit-wrap')
    if (submitWrap) container.appendChild(submitWrap)

    // 3. Ajusta inputs numéricos
    const fixed = document.getElementById('lkn_fee_recovery_setting_field_fixed')
    const percent = document.getElementById('lkn_fee_recovery_setting_field_percent')
    ;[fixed, percent].forEach(function (input) {
      if (!input) return
      input.setAttribute('min', '0')
      input.setAttribute('step', '0.01')
    })

    // 4. Aviso da versão PRO — só quando o PRO não está ativo
    const proIsActive = document.getElementById('lkn_fee_recovery_pro_setting_field_license')
    if (!proIsActive && typeof lknRecoveryFeeAdmin !== 'undefined') {
      const notice = document.createElement('div')
      notice.id = 'lkn-fee-recovery-notice'
      notice.innerHTML = lknRecoveryFeeAdmin.notice + ' <a href="https://www.linknacional.com/wordpress/" target="_blank">Fee Recovery Pro</a>'
      container.insertBefore(notice, container.firstChild)

      // Desabilita as opções que só o PRO entrega
      const options = document.getElementsByName('lkn_fee_recovery_setting_field')
      ;[1, 2].forEach(function (i) {
        if (!options[i]) return
        options[i].parentElement.setAttribute('style', 'color: #ababab; cursor: not-allowed;')
        options[i].setAttribute('disabled', '')
        options[i].setAttribute('style', 'cursor: not-allowed;')
      })
    }

    // 5. Layout flex + card lateral
    const flex = document.createElement('div')
    flex.id = 'lknFeeSettingsFlexContainer'
    container.parentNode.insertBefore(flex, container)
    flex.appendChild(container)

    const cardHTML = typeof lknRecoveryFeeAdmin !== 'undefined' ? lknRecoveryFeeAdmin.sidebarCard : ''
    if (cardHTML && cardHTML.trim()) {
      const holder = document.createElement('div')
      holder.innerHTML = cardHTML
      if (holder.firstElementChild) {
        flex.appendChild(holder.firstElementChild)
      }
    }
  })
  // eslint-disable-next-line no-undef
})(jQuery)

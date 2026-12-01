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

    // O Give renderiza mais de uma tabela com esta classe (taxas/licenca numa,
    // VFB/Legacy noutra). Precisamos de todas, nao so da primeira.
    var tables = Array.prototype.slice.call(
      document.querySelectorAll('table.form-table.give-setting-tab-body-general')
    )
    if (!tables.length) return

    // 1. Cada linha vira um card e recebe um grupo (painel)
    var rows = []
    tables.forEach(function (tbl) {
      Array.prototype.slice.call(tbl.querySelectorAll('tr')).forEach(function (tr) {
        // ignora linhas de tabela aninhada (nao trazem campo do plugin)
        if (tr.closest('table') !== tbl) return
        tr.classList.add('lkn-fee-card-row')
        tr.setAttribute('data-lkn-panel', lknFeePanelForRow(tr))
        rows.push(tr)
      })
    })

    function lknFeePanelForRow (tr) {
      var input = tr.querySelector('input, select, textarea')
      var name = input ? input.getAttribute('name') : ''

      if (!name) return 'forms'
      if (name.indexOf('_license') !== -1) return 'license'
      if (name.indexOf('setting_field') !== -1) return 'fee'
      return 'forms'
    }

    // 2. Container do conteúdo
    const container = document.createElement('div')
    container.className = 'lkn-fee-settings-container'
    tables[0].parentNode.insertBefore(container, tables[0])
    tables.forEach(function (tbl) { container.appendChild(tbl) })

    const submitWrap = document.querySelector('.give-submit-wrap')
    if (submitWrap) container.appendChild(submitWrap)

    // 2.1 Nav de abas (adaptada do .lkn-pix-menu do PIX)
    var panels = [
      { id: 'fee', label: 'Taxas' },
      { id: 'license', label: 'Licença' },
      { id: 'forms', label: 'Formulários' }
    ]
    var present = panels.filter(function (panel) {
      return rows.some(function (tr) { return tr.getAttribute('data-lkn-panel') === panel.id })
    })

    if (present.length > 1) {
      container.setAttribute('data-lkn-active-panel', present[0].id)

      var menu = document.createElement('ul')
      menu.className = 'lkn-fee-menu'

      present.forEach(function (panel, index) {
        var item = document.createElement('li')
        item.textContent = panel.label
        item.setAttribute('data-lkn-target', panel.id)
        if (index === 0) item.classList.add('lkn-fee-menu-ativo')

        item.addEventListener('click', function () {
          menu.querySelectorAll('li').forEach(function (li) {
            li.classList.remove('lkn-fee-menu-ativo')
          })
          item.classList.add('lkn-fee-menu-ativo')
          container.setAttribute('data-lkn-active-panel', panel.id)
        })

        menu.appendChild(item)
      })

      container.insertBefore(menu, tables[0].parentNode === container ? tables[0] : container.firstChild)
    }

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
      container.insertBefore(notice, tables[0].parentNode === container ? tables[0] : container.firstChild)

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

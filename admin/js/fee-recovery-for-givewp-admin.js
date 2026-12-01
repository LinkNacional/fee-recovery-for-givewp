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
        lknFeeBuildCardHeader(tr)
        rows.push(tr)
      })
    })

    /**
     * Segue o padrao do PIX:
     *   th = coluna da esquerda (titulo + descricao do campo)
     *   td = card branco (label + subtitulo + divisor + campo)
     * Os textos do card vem dos atributos gerados na definicao do campo:
     * bloco_title, block_sub_title e block_description.
     */
    function lknFeeBuildCardHeader (tr) {
      var th = tr.querySelector('th')
      var td = tr.querySelector('td')
      if (!th || !td || td.querySelector('.lkn-fee-card-body')) return

      // 1. a descricao do campo passa para a coluna da esquerda
      var descEl = td.querySelector('.give-field-description')
      if (descEl) {
        var thParagraph = document.createElement('p')
        while (descEl.firstChild) {
          thParagraph.appendChild(descEl.firstChild)
        }
        th.appendChild(thParagraph)
        descEl.parentNode.removeChild(descEl)
      }

      // 2. metadados do campo
      var field = td.querySelector('input, select, textarea, fieldset')
      if (field && 'fieldset' === field.tagName.toLowerCase()) {
        field = field.querySelector('input') || field
      }
      if (!field) return

      var blockTitle = field.getAttribute('bloco_title')
      var blockSubtitle = field.getAttribute('block_sub_title')
      var blockDescription = field.getAttribute('block_description')

      var body = document.createElement('div')
      body.className = 'lkn-fee-card-body'

      if (blockTitle) {
        var label = document.createElement('label')
        label.className = 'lkn-fee-card-label'
        label.textContent = blockTitle
        if (field.getAttribute('id')) {
          label.setAttribute('for', field.getAttribute('id'))
        }
        body.appendChild(label)
      }

      if (blockSubtitle) {
        var subtitle = document.createElement('div')
        subtitle.className = 'lkn-fee-subtitle'
        var subtitleParagraph = document.createElement('p')
        subtitleParagraph.textContent = blockSubtitle
        subtitle.appendChild(subtitleParagraph)
        body.appendChild(subtitle)
      }

      if (blockDescription) {
        var description = document.createElement('p')
        description.className = 'lkn-fee-description'
        description.textContent = blockDescription
        body.appendChild(description)
      }

      var divider = document.createElement('div')
      divider.className = 'lkn-fee-card-divider'
      body.appendChild(divider)

      // 3. insere antes do campo, preservando o campo original
      td.insertBefore(body, td.firstChild)
    }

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
      { id: 'fee', label: 'Taxas', title: 'Configurações de Taxa' },
      { id: 'license', label: 'Licença', title: 'Configurações de Licença' },
      { id: 'forms', label: 'Formulários', title: 'Configurações dos Formulários' }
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

      // Titulo de secao por painel (mesmo padrao do PGPFGForGivewpAdminSettingsP do PIX).
      // Monta em ordem e insere o bloco de uma vez, senao os titulos saem invertidos.
      var headingFragment = document.createDocumentFragment()
      present.forEach(function (panel) {
        var heading = document.createElement('div')
        heading.className = 'lkn-fee-panel-heading'
        heading.setAttribute('data-lkn-panel-heading', panel.id)

        var paragraph = document.createElement('p')
        paragraph.className = 'lkn-fee-panel-title'
        paragraph.textContent = panel.title
        heading.appendChild(paragraph)

        heading.appendChild(document.createElement('hr'))

        headingFragment.appendChild(heading)
      })

      container.insertBefore(headingFragment, tables[0])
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

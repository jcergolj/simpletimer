import { Controller } from '@hotwired/stimulus'

export default class extends Controller {
  static targets = ['checkbox', 'fields', 'allowance']

  connect() {
    this.toggle()
  }

  toggle() {
    const enabled = this.checkboxTarget.checked

    this.fieldsTarget.hidden = !enabled
    this.allowanceTarget.disabled = !enabled
    this.allowanceTarget.required = enabled
  }
}

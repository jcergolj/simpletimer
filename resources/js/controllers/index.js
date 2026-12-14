import { lazyLoadControllersFrom } from '@hotwired/stimulus-loading'
import { Stimulus } from 'libs/stimulus'

lazyLoadControllersFrom('controllers', Stimulus)

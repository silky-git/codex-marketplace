import { nextTick } from 'vue'
import { lang, setLang, toggleLang } from '../../src/store/lang'

describe('language store', () => {
  it('sets html lang and dir for en', async () => {
    setLang('en')
    await nextTick()
    expect(document.documentElement.lang).toBe('en')
    expect(document.documentElement.dir).toBe('ltr')
  })

  it('sets html lang and dir for ar', async () => {
    setLang('ar')
    await nextTick()
    expect(document.documentElement.lang).toBe('ar')
    expect(document.documentElement.dir).toBe('rtl')
  })

  it('toggles language', async () => {
    setLang('en')
    await nextTick()
    toggleLang()
    await nextTick()
    expect(lang.value).toBe('ar')
  })
})

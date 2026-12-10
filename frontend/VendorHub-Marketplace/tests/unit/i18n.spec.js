import { t } from '../../src/i18n'

describe('i18n', () => {
  it('returns english key when present', () => {
    expect(typeof t('en', 'goodMorning')).toBe('string')
  })

  it('returns arabic key when present', () => {
    expect(typeof t('ar', 'goodMorning')).toBe('string')
  })

  it('falls back safely when key missing', () => {
    expect(t('en', '__missing__')).toBe('__missing__')
  })
})

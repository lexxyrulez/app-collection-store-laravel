// Store-wide behaviour: install the store itself, and count + open app installs.
(() => {
  let deferred = null
  const storeButtons = () => document.querySelectorAll('[data-install-store]')
  const standalone = matchMedia('(display-mode: standalone)').matches || navigator.standalone
  const isIOS = /iphone|ipad|ipod/i.test(navigator.userAgent)

  if ('serviceWorker' in navigator) navigator.serviceWorker.register('/sw.js').catch(() => {})

  // Android / desktop Chrome & Edge: show our own Install button.
  addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault()
    deferred = e
    storeButtons().forEach((b) => (b.hidden = false))
    document.querySelectorAll('[data-hide-when-installable]').forEach((el) => (el.hidden = true))
  })
  addEventListener('appinstalled', () => storeButtons().forEach((b) => (b.hidden = true)))

  // iPhone has no install prompt, so the button shows instructions instead.
  if (isIOS && !standalone) storeButtons().forEach((b) => (b.hidden = false))

  const tip = document.querySelector('[data-ios-tip]')
  document.querySelector('[data-close-tip]')?.addEventListener('click', () => (tip.hidden = true))

  storeButtons().forEach((b) =>
    b.addEventListener('click', async () => {
      if (deferred) {
        deferred.prompt()
        await deferred.userChoice
        deferred = null
        storeButtons().forEach((x) => (x.hidden = true))
      } else if (tip) {
        tip.hidden = false
      }
    }),
  )

  // Language and theme apply as soon as one is chosen.
  const prefs = document.querySelector('[data-prefs]')
  prefs?.addEventListener('change', () => prefs.requestSubmit())

  // App page: count the install, then open the app so the phone can install it.
  const appBtn = document.querySelector('[data-install-app]')
  appBtn?.addEventListener('click', async (e) => {
    e.preventDefault()
    appBtn.textContent = appBtn.dataset.opening
    try {
      const res = await fetch(appBtn.dataset.installApp, {
        method: 'POST',
        headers: { Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
      })
      const data = await res.json()
      const count = document.querySelector('[data-install-count]')
      if (count && data.installs != null) count.textContent = Number(data.installs).toLocaleString()
    } catch {}
    location.href = appBtn.dataset.url
  })
})()

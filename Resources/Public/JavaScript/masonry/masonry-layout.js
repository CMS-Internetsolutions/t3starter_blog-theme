const initializeMasonry = () => {
    window.setTimeout(() => {
        document.querySelectorAll('[data-masonry]').forEach((grid) => {
            const masonry = window.Masonry && window.Masonry.data(grid)
            if (!masonry) return

            const relayout = () => masonry.layout()

            grid.querySelectorAll('img').forEach((image) => {
                if (image.complete) return

                image.addEventListener('load', relayout, { once: true })
                image.addEventListener('error', relayout, { once: true })
            })

            if (document.readyState === 'complete') {
                relayout()
            } else {
                window.addEventListener('load', relayout, { once: true })
            }
        })
    }, 0)
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeMasonry, { once: true })
} else {
    initializeMasonry()
}
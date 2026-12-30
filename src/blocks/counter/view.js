/**
 * Counts each Counter block's number up from 0 when it first scrolls into view.
 * The server prints the final number, so the page reads correctly without JavaScript.
 */
( function () {
    var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches

    /**
     * Animates one number element to its target.
     *
     * @param {HTMLElement} element  Number element.
     * @param {number}      target   Final whole number.
     * @param {number}      duration Animation time in milliseconds.
     */
    function run (element, target, duration) {
        var start = null

        /**
         * Draws one frame with an ease-out curve.
         *
         * @param {number} now Frame time from requestAnimationFrame.
         */
        function frame (now) {
            if (start === null) start = now

            var progress = Math.min((now - start) / duration, 1)
            var eased = 1 - Math.pow(1 - progress, 3)

            element.textContent = String(Math.round(target * eased))

            if (progress < 1) requestAnimationFrame(frame)
        }

        requestAnimationFrame(frame)
    }

    /** Prepares every Counter block on the page. */
    function init () {
        var counters = document.querySelectorAll('.wp-block-gridpixl-counter')

        if (reduced || !('IntersectionObserver' in window)) return

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return

                observer.unobserve(entry.target)

                var number = entry.target.querySelector('.counter-number')
                var target = parseInt(number && number.textContent, 10)
                var duration = parseInt(entry.target.getAttribute('data-duration'), 10)

                if (isNaN(target) || !duration) return

                number.textContent = '0'
                run(number, target, duration)
            })
        }, { threshold: 0.3 })

        counters.forEach(function (counter) {
            observer.observe(counter)
        })
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init)
    } else {
        init()
    }
}() )

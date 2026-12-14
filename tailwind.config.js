/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  darkMode: "class",
  theme: {
    extend: {
      colors: {
        surface: {
          DEFAULT: "var(--surface)",
          elevated: "var(--surface-elevated)",
          subtle: "var(--surface-subtle)",
        },
        ink: {
          DEFAULT: "var(--text-primary)",
          secondary: "var(--text-secondary)",
          muted: "var(--text-muted)",
        },
        rule: {
          DEFAULT: "var(--border-default)",
          subtle: "var(--border-subtle)",
          strong: "var(--border-strong)",
        },
        accent: {
          DEFAULT: "var(--accent)",
          text: "var(--accent-text)",
          fg: "var(--accent-fg)",
          hover: "var(--accent-hover)",
          subtle: "var(--accent-subtle)",
        },
        status: {
          success: "var(--success)",
          "success-subtle": "var(--success-subtle)",
          warning: "var(--warning)",
          "warning-subtle": "var(--warning-subtle)",
          danger: "var(--danger)",
          "danger-subtle": "var(--danger-subtle)",
        },
      },
      fontFamily: {
        sans: ['"Inter"', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
        headline: ['"Plus Jakarta Sans"', '"Inter"', 'system-ui', 'sans-serif'],
        mono: ['"JetBrains Mono"', 'ui-monospace', 'SFMono-Regular', 'Menlo', 'monospace'],
      },
      fontSize: {
        'swiss-display': ['2.25rem', { lineHeight: '1.1', letterSpacing: '-0.03em', fontWeight: '700' }],
        'swiss-h1': ['1.5rem', { lineHeight: '1.2', letterSpacing: '-0.02em', fontWeight: '700' }],
        'swiss-h2': ['1.125rem', { lineHeight: '1.3', letterSpacing: '-0.015em', fontWeight: '600' }],
        'swiss-h3': ['0.9375rem', { lineHeight: '1.4', letterSpacing: '-0.005em', fontWeight: '600' }],
        'swiss-body': ['0.875rem', { lineHeight: '1.6', letterSpacing: '0', fontWeight: '400' }],
        'swiss-micro': ['0.6875rem', { lineHeight: '1.2', letterSpacing: '0.06em', fontWeight: '600' }],
      },
      boxShadow: {
        subtle: 'var(--elevation-subtle)',
        lift: 'var(--elevation-lift)',
        modal: 'var(--elevation-modal)',
      },
      transitionDuration: {
        120: '120ms',
        200: '200ms',
        320: '320ms',
      },
      transitionTimingFunction: {
        swiss: 'cubic-bezier(0.2, 0, 0, 1)',
        kinetic: 'cubic-bezier(0.4, 0, 0.2, 1)',
      },
      keyframes: {
        'swiss-fade-up': {
          '0%': { opacity: '0', transform: 'translateY(10px)' },
          '100%': { opacity: '1', transform: 'translateY(0)' },
        },
        'swiss-fade': {
          '0%': { opacity: '0' },
          '100%': { opacity: '1' },
        },
        'bell-ring': {
          '0%, 100%': { transform: 'rotate(0deg)' },
          '20%': { transform: 'rotate(12deg)' },
          '40%': { transform: 'rotate(-10deg)' },
          '60%': { transform: 'rotate(6deg)' },
          '80%': { transform: 'rotate(-4deg)' },
        },
      },
      animation: {
        'swiss-fade-up': 'swiss-fade-up 320ms cubic-bezier(0.2, 0, 0, 1) both',
        'swiss-fade': 'swiss-fade 200ms cubic-bezier(0.2, 0, 0, 1) both',
        'bell-ring': 'bell-ring 520ms cubic-bezier(0.4, 0, 0.2, 1)',
      },
    },
  },
  plugins: [],
}

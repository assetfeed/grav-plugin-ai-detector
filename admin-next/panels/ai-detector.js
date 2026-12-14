// Context panel for the page editor in Admin2. Admin2 sets window.__GRAV_PANEL_TAG to the element name (grav-ai-detector--panel).
// The server reads the saved Markdown of the page and sends it to the AssetFeed detector; this file never sees the API key.
const VERDICT = { AI: 'Likely AI', UNSURE: 'Unsure', HUMAN: 'Likely human' };
const SKIP = {
    too_short: 'The text is too short to check. Add a few more sentences, save the page and check again.',
    unsupported_language: 'Only English text can be checked for now.',
};

class AiDetectorPanel extends HTMLElement {
    static get observedAttributes() {
        return ['route'];
    }

    connectedCallback() {
        this.style.cssText = 'display:flex;flex-direction:column;height:100%;box-sizing:border-box;padding:16px;gap:12px;overflow:auto;font:14px/1.4 system-ui,sans-serif';
        this.render();
    }

    attributeChangedCallback() {
        if (this.isConnected) this.render();
    }

    text(tag, content, style = '') {
        const el = document.createElement(tag);
        el.textContent = content;
        el.style.cssText = style;
        return el;
    }

    render(state = {}) {
        const head = document.createElement('div');
        head.style.cssText = 'display:flex;align-items:center;justify-content:space-between';
        const close = this.text('button', 'Close', 'cursor:pointer');
        close.type = 'button';
        close.onclick = () => this.dispatchEvent(new CustomEvent('close'));
        head.append(this.text('strong', 'Check for AI writing'), close);

        const run = this.text('button', state.busy ? 'Checking...' : state.result ? 'Recheck' : 'Check this page', 'cursor:pointer;align-self:flex-start;padding:6px 14px');
        run.type = 'button';
        run.disabled = !!state.busy;
        run.onclick = () => this.run();

        const out = document.createElement('div');
        out.setAttribute('role', 'status');
        if (state.error) out.append(this.text('p', state.error, 'margin:0'));
        else if (state.result?.status === 'ok') {
            const r = state.result;
            const flagged = (r.windows || []).filter((w) => String(w.verdict).toUpperCase() === 'AI').length;
            out.append(
                this.text('p', `AI text ${Math.round(Math.min(1, Math.max(0, Number(r.ai_fraction) || 0)) * 100)}%`, 'margin:0;font-size:20px;font-weight:600'),
                this.text('p', VERDICT[String(r.verdict).toUpperCase()] || 'Unsure', 'margin:4px 0 0'),
                this.text('p', `${flagged} ${flagged === 1 ? 'passage' : 'passages'} likely AI.`, 'margin:4px 0 0'),
            );
        } else if (state.result) out.append(this.text('p', SKIP[state.result.status] || 'No result for this page.', 'margin:0'));
        else out.append(this.text('p', 'Checks the saved text of this page. Save your changes first.', 'margin:0'));

        this.replaceChildren(head, run, out);
    }

    async run() {
        const route = this.getAttribute('route');
        if (!route) return;
        this.render({ busy: true });
        try {
            this.render({ result: await window.__GRAV_API.post('/ai-detector/check', { route }) });
        } catch (e) {
            this.render({ error: e?.message || 'Could not reach the AI detector.' });
        }
    }
}

customElements.define(window.__GRAV_PANEL_TAG, AiDetectorPanel);

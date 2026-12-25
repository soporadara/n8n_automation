import React, { useEffect, useRef } from 'react';
import { BRAND } from '../data/fleet';

export default function EcwidSection() {
  const initializedRef = useRef(false);

  useEffect(() => {
    if (initializedRef.current) return;
    initializedRef.current = true;

    window.ec = window.ec || {};
    window.ec.config = window.ec.config || {};
    window.ec.config.storefrontUrls = { cleanUrls: true };

    const mountBrowser = () => {
      if (typeof window.xProductBrowser === 'function') {
        window.xProductBrowser(
          'categoriesPerRow=3',
          'views=grid(20,3) list(60) table(60)',
          'categoryView=grid',
          'searchView=list',
          `id=my-store-${BRAND.ecwidStoreId}`
        );
        return true;
      }
      return false;
    };

    if (!mountBrowser()) {
      const interval = window.setInterval(() => {
        if (mountBrowser()) {
          window.clearInterval(interval);
        }
      }, 250);

      const timeout = window.setTimeout(() => {
        window.clearInterval(interval);
      }, 15000);

      return () => {
        window.clearInterval(interval);
        window.clearTimeout(timeout);
      };
    }
  }, []);

  return (
    <section id="store" className="section-block section-surface">
      <div className="container">
        <div className="section-header">
          <div>
            <span className="section-kicker">07 // LIVE COMMERCIAL STOREFRONT</span>
            <h2 className="section-title">Direct Equipment &amp; Attachment Ordering</h2>
          </div>
          <p className="section-desc">
            Browse real-time serialized inventory, bundle hydraulic attachments, and lock in
            factory-direct pricing with clean URLs enabled. Commercial wire, ACH, card, and
            equipment financing accepted.
          </p>
        </div>

        <div className="store-meta-strip">
          <span>STORE ID // #{BRAND.ecwidStoreId}</span>
          <span>CLEAN URLS ENABLED</span>
          <span>48-STATE INSURED FREIGHT</span>
          <span>TAX-EXEMPT RESALE CERTIFICATES ACCEPTED</span>
        </div>

        <div className="ecwid-shell">
          <div id={`my-store-${BRAND.ecwidStoreId}`} />
        </div>
      </div>
    </section>
  );
}

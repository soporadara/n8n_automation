import React, { useState } from 'react';
import { BRAND } from '../data/fleet';

const NAV_LINKS = [
  { num: '01', label: 'Fleet', href: '#fleet' },
  { num: '02', label: 'Specs', href: '#specs' },
  { num: '03', label: 'Attachments', href: '#attachments' },
  { num: '04', label: 'Freight', href: '#freight' },
  { num: '05', label: 'Resources', href: '#articles' },
  { num: '06', label: 'Store', href: '#store' }
];

export default function Header({ onOpenQuote }) {
  const [menuOpen, setMenuOpen] = useState(false);

  return (
    <header className="site-header">
      <div className="utility-bar">
        <div className="container utility-bar__inner">
          <div className="utility-bar__left">
            <span className="status-dot" aria-hidden="true" />
            <span>CLASS 5 COMMERCIAL DEALERSHIP // {BRAND.hq.toUpperCase()}</span>
          </div>
          <div className="utility-bar__right">
            <span>48-STATE DIRECT FREIGHT</span>
            <span className="sep">/</span>
            <span>EPA TIER 4 FINAL</span>
            <span className="sep">/</span>
            <a href={`tel:${BRAND.phone.replace(/[^0-9]/g, '')}`} className="utility-phone">
              DISPATCH: {BRAND.phone}
            </a>
          </div>
        </div>
      </div>

      <div className="main-nav-wrap">
        <div className="container main-nav">
          <a href="#top" className="brand-lockup" aria-label={BRAND.name}>
            <svg
              className="brand-mark"
              width="34"
              height="34"
              viewBox="0 0 34 34"
              fill="none"
              xmlns="http://www.w3.org/2000/svg"
              aria-hidden="true"
            >
              <rect x="1" y="1" width="32" height="32" stroke="#0F172A" strokeWidth="2" fill="#FFFFFF" />
              <path d="M7 25L14.5 10L20 20L23.5 14L28 25H7Z" fill="#2563EB" />
              <path d="M7 25H28" stroke="#0F172A" strokeWidth="2" />
            </svg>
            <div className="brand-text">
              <span className="brand-name">IRONPEAK</span>
              <span className="brand-sub">EXCAVATORS USA</span>
            </div>
          </a>

          <nav className="desktop-nav" aria-label="Primary navigation">
            {NAV_LINKS.map((item) => (
              <a key={item.href} href={item.href} className="nav-link">
                <span className="nav-num">{item.num}</span>
                <span>{item.label}</span>
              </a>
            ))}
          </nav>

          <div className="header-actions">
            <button type="button" className="btn btn-outline btn-sm" onClick={() => onOpenQuote(null)}>
              Request Quote
            </button>
            <a href="#store" className="btn btn-primary btn-sm">
              Shop Inventory
            </a>
            <button
              type="button"
              className="mobile-toggle"
              aria-label="Toggle menu"
              aria-expanded={menuOpen}
              onClick={() => setMenuOpen((prev) => !prev)}
            >
              <span />
              <span />
              <span />
            </button>
          </div>
        </div>
      </div>

      {menuOpen && (
        <div className="mobile-drawer">
          <div className="container mobile-drawer__inner">
            {NAV_LINKS.map((item) => (
              <a
                key={item.href}
                href={item.href}
                className="mobile-nav-link"
                onClick={() => setMenuOpen(false)}
              >
                <span className="nav-num">{item.num}</span>
                <span>{item.label}</span>
              </a>
            ))}
            <div className="mobile-drawer__cta">
              <button
                type="button"
                className="btn btn-outline"
                onClick={() => {
                  setMenuOpen(false);
                  onOpenQuote(null);
                }}
              >
                Request Commercial Quote
              </button>
              <a href="#store" className="btn btn-primary" onClick={() => setMenuOpen(false)}>
                Shop Live Inventory
              </a>
            </div>
          </div>
        </div>
      )}
    </header>
  );
}

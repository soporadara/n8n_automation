import React from 'react';
import { BRAND } from '../data/fleet';

export default function Footer({ onOpenQuote }) {
  return (
    <footer className="site-footer">
      <div className="container">
        <div className="footer-grid">
          <div className="footer-col footer-brand-col">
            <div className="brand-lockup">
              <svg
                className="brand-mark"
                width="32"
                height="32"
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
            </div>
            <p className="footer-about">
              Commercial Class 5 compact heavy-equipment dealership engineered for US grading,
              utility, landscape, and material-handling fleets. Direct freight dispatch from Denver,
              CO &amp; Salt Lake City, UT.
            </p>
            <div className="footer-badges">
              <span>EPA TIER 4 FINAL</span>
              <span>ISO 9001 MFG</span>
              <span>48-STATE FREIGHT</span>
            </div>
          </div>

          <div className="footer-col">
            <h4>FLAGSHIP FLEET</h4>
            <ul>
              <li><a href="#fleet">IP-27X Mini Excavator</a></li>
              <li><a href="#fleet">IP-V900 Compact Track Loader</a></li>
              <li><a href="#fleet">IP-WL420 Articulated Wheel Loader</a></li>
              <li><a href="#fleet">IP-FL35 Yard &amp; Dock Forklift</a></li>
              <li><a href="#attachments">Hydraulic Attachments (6)</a></li>
            </ul>
          </div>

          <div className="footer-col">
            <h4>DEALERSHIP &amp; SUPPORT</h4>
            <ul>
              <li><a href="#specs">Technical Specs Matrix</a></li>
              <li><a href="#freight">48-State Freight Process</a></li>
              <li><a href="#testimonials">Verified Contractor Reviews</a></li>
              <li><a href="#articles">Buying &amp; Maintenance Guides</a></li>
              <li><a href="#faq">Warranty &amp; Parts FAQ</a></li>
            </ul>
          </div>

          <div className="footer-col">
            <h4>DISPATCH &amp; SALES DESK</h4>
            <ul className="footer-contact-list">
              <li>
                <span>PHONE</span>
                <a href={`tel:${BRAND.phone.replace(/[^0-9]/g, '')}`}>{BRAND.phone}</a>
              </li>
              <li>
                <span>EMAIL</span>
                <a href={`mailto:${BRAND.email}`}>{BRAND.email}</a>
              </li>
              <li>
                <span>YARDS</span>
                <strong>{BRAND.hq}</strong>
              </li>
              <li>
                <span>HOURS</span>
                <strong>Mon–Sat, 7:00 AM – 6:00 PM MT</strong>
              </li>
            </ul>
            <button
              type="button"
              className="btn btn-primary btn-sm"
              style={{ marginTop: '14px', width: '100%' }}
              onClick={() => onOpenQuote(null)}
            >
              Request Commercial Quote
            </button>
          </div>
        </div>

        <div className="footer-bottom">
          <div>
            © {new Date().getFullYear()} {BRAND.name} ({BRAND.domain}). All specifications subject
            to continuous engineering refinement.
          </div>
          <div className="footer-bottom__links">
            <span>Storefront #{BRAND.ecwidStoreId}</span>
            <span>•</span>
            <span>Clean URLs Active</span>
            <span>•</span>
            <span>Class 5 Commercial Dealership</span>
          </div>
        </div>
      </div>
    </footer>
  );
}

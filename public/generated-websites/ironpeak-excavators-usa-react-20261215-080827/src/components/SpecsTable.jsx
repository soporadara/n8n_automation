import React, { useState } from 'react';
import { FLEET_MACHINES } from '../data/fleet';

const SPEC_ROWS = [
  { key: 'operatingWeight', label: 'Operating Weight' },
  { key: 'engine', label: 'Engine / Emissions' },
  { key: 'horsepower', label: 'Gross Horsepower' },
  { key: 'maxDigDepth', label: 'Max Dig Depth / Lift Height' },
  { key: 'maxReach', label: 'Reach / Mast Tilt' },
  { key: 'breakoutForce', label: 'Breakout / Rated Capacity' },
  { key: 'hydraulicFlow', label: 'Auxiliary Hydraulic Flow' },
  { key: 'travelSpeed', label: 'Travel Speed' },
  { key: 'machineWidth', label: 'Overall Width' },
  { key: 'fuelCapacity', label: 'Fuel Tank Capacity' },
  { key: 'couplerType', label: 'Quick-Attach / Coupler' },
  { key: 'warranty', label: 'Commercial Warranty' }
];

export default function SpecsTable({ onOpenQuote }) {
  const [highlightCol, setHighlightCol] = useState(null);

  return (
    <section id="specs" className="section-block">
      <div className="container">
        <div className="section-header">
          <div>
            <span className="section-kicker">02 // TECHNICAL SPECIFICATION MATRIX</span>
            <h2 className="section-title">Side-by-Side Engineering Comparison</h2>
          </div>
          <p className="section-desc">
            Compare operating weights, hydraulic GPM flow, dimensions, and EPA Tier 4 Final
            powertrains across our entire Class 5 lineup. Click a model header to highlight its
            column.
          </p>
        </div>

        <div className="specs-table-wrap">
          <table className="specs-table">
            <thead>
              <tr>
                <th className="sticky-col">ENGINEERING PARAMETER</th>
                {FLEET_MACHINES.map((machine) => (
                  <th
                    key={machine.id}
                    className={highlightCol === machine.id ? 'is-highlighted' : ''}
                    onClick={() =>
                      setHighlightCol((prev) => (prev === machine.id ? null : machine.id))
                    }
                  >
                    <span className="table-code">{machine.code}</span>
                    <span className="table-name">{machine.name.replace('IronPeak ', '')}</span>
                    <span className="table-price">${machine.price.toLocaleString()}</span>
                  </th>
                ))}
              </tr>
            </thead>
            <tbody>
              {SPEC_ROWS.map((row) => (
                <tr key={row.key}>
                  <td className="sticky-col spec-label-cell">{row.label}</td>
                  {FLEET_MACHINES.map((machine) => (
                    <td
                      key={`${machine.id}-${row.key}`}
                      className={highlightCol === machine.id ? 'is-highlighted' : ''}
                    >
                      {machine.specs[row.key]}
                    </td>
                  ))}
                </tr>
              ))}
              <tr className="specs-cta-row">
                <td className="sticky-col spec-label-cell">COMMERCIAL ACTION</td>
                {FLEET_MACHINES.map((machine) => (
                  <td
                    key={`${machine.id}-cta`}
                    className={highlightCol === machine.id ? 'is-highlighted' : ''}
                  >
                    <button
                      type="button"
                      className="btn btn-outline btn-sm"
                      onClick={() => onOpenQuote(machine.name)}
                    >
                      Quote {machine.code}
                    </button>
                  </td>
                ))}
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>
  );
}

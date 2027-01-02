add_action('wp_footer', function () {
    if ((int) get_queried_object_id() !== 645) {
        return;
    }

    $ohmfinder_js = <<<'OHMFINDER_JS'
(() => {
  function initializeOhmfinder() {
    const root = document.getElementById("ohmfinder-widget");
    if (!root) return;

    const e12Base = [1, 1.2, 1.5, 1.8, 2.2, 2.7, 3.3, 3.9, 4.7, 5.6, 6.8, 8.2];
    const e24Base = [1, 1.1, 1.2, 1.3, 1.5, 1.6, 1.8, 2, 2.2, 2.4, 2.7, 3, 3.3, 3.6, 3.9, 4.3, 4.7, 5.1, 5.6, 6.2, 6.8, 7.5, 8.2, 9.1];
    const e96Base = [
      1, 1.02, 1.05, 1.07, 1.1, 1.13, 1.15, 1.18, 1.21, 1.24, 1.27, 1.3,
      1.33, 1.37, 1.4, 1.43, 1.47, 1.5, 1.54, 1.58, 1.62, 1.65, 1.69, 1.74,
      1.78, 1.82, 1.87, 1.91, 1.96, 2, 2.05, 2.1, 2.15, 2.21, 2.26, 2.32,
      2.37, 2.43, 2.49, 2.55, 2.61, 2.67, 2.74, 2.8, 2.87, 2.94, 3.01, 3.09,
      3.16, 3.24, 3.32, 3.4, 3.48, 3.57, 3.65, 3.74, 3.83, 3.92, 4.02, 4.12,
      4.22, 4.32, 4.42, 4.53, 4.64, 4.75, 4.87, 4.99, 5.11, 5.23, 5.36, 5.49,
      5.62, 5.76, 5.9, 6.04, 6.19, 6.34, 6.49, 6.65, 6.81, 6.98, 7.15, 7.32,
      7.5, 7.68, 7.87, 8.06, 8.25, 8.45, 8.66, 8.87, 9.09, 9.31, 9.53, 9.76
    ];

    function makeSeries(base) {
      const values = [];
      for (let decade = 0; decade <= 7; decade += 1) {
        for (const value of base) values.push(value * (10 ** decade));
      }
      return values;
    }

    const seriesByName = {
      E12: makeSeries(e12Base),
      E24: makeSeries(e24Base),
      E96: makeSeries(e96Base)
    };

    const $ = (selector) => root.querySelector(selector);
    const summary = $("#ohmfinder-summary");
    const results = $("#ohmfinder-results");

    function setMessage(message, isError = false) {
      summary.textContent = message;
      summary.classList.toggle("ohmfinder-error", isError);
    }

    function nearest(target, series) {
      let result = series[0];
      let oldDifference = Math.abs(target - result);

      for (const value of series) {
        const difference = Math.abs(target - value);
        if (difference <= oldDifference) {
          oldDifference = difference;
          result = value;
        }
      }
      return result;
    }

    function deviation(value, target) {
      return ((value - target) / target) * 100;
    }

    function findCombinations(target, series, circuit, start = null) {
      const pairs = [];
      if (start === null) {
        for (let i = 0; i < series.length; i += 1) {
          for (let j = i; j < series.length; j += 1) {
            pairs.push([series[i], series[j]]);
          }
        }
      } else {
        for (const second of series) pairs.push([start, second]);
      }

      const combinations = pairs.map(([r1, r2]) => {
        const total = circuit === "series"
          ? r1 + r2
          : (r1 * r2) / (r1 + r2);
        return { r1, r2, deviation: deviation(total, target) };
      });

      combinations.sort((a, b) => Math.abs(a.deviation) - Math.abs(b.deviation));
      return combinations.slice(0, 5);
    }

    function formatValue(value) {
      return Number(value.toPrecision(6)).toString();
    }

    function addRow(circuit, target, seriesName, amount, values, percent, maxDeviation) {
      const row = document.createElement("tr");
      if (Math.abs(percent) > maxDeviation) {
        row.classList.add("ohmfinder-outside-tolerance");
      }

      const cells = [
        circuit === "series" ? "Series" : "Parallel",
        formatValue(target),
        seriesName,
        String(amount),
        values,
        percent.toFixed(2)
      ];

      for (const value of cells) {
        const cell = document.createElement("td");
        cell.textContent = value;
        row.appendChild(cell);
      }
      results.appendChild(row);
    }

    $("#ohmfinder-calculate").addEventListener("click", () => {
      const targetText = $("#ohmfinder-target").value.trim();
      const amountText = $("#ohmfinder-amount").value.trim();
      const deviationText = $("#ohmfinder-deviation").value.trim();

      if (!targetText || !amountText || !deviationText) {
        setMessage("Fields are empty. Please fill out.", true);
        return;
      }

      const target = Number(targetText);
      const amount = Number(amountText);
      const maxDeviation = Number(deviationText);
      const startText = $("#ohmfinder-start").value.trim();
      const start = startText ? Number(startText) : 0;
      const seriesName = $("#ohmfinder-series").value;
      const series = seriesByName[seriesName];
      const circuit = $('input[name="ohmfinder-circuit"]:checked').value;

      if (!Number.isFinite(target) || target <= 0 ||
          !Number.isInteger(amount) || amount < 1 || amount > 2 ||
          !Number.isFinite(maxDeviation) || maxDeviation < 0 ||
          !Number.isFinite(start) || start < 0) {
        setMessage("Enter a positive target, an amount of 1 or 2, and non-negative start/deviation values.", true);
        return;
      }

      const parameterMessage =
        `Used parameters for calculation:\nCircuit: ${circuit === "series" ? "Series" : "Parallel"}\n` +
        `Resistor value: ${targetText} Ohm\nE-series: ${seriesName}\n` +
        `Max. amount of resistors: ${amount}\nTolerance: ${deviationText}%`;
      setMessage(parameterMessage);

      if (start > 0) {
        if (circuit === "series" && start >= target) {
          setMessage("For a series circuit, Start value must be below Target value.", true);
          return;
        }
        if (circuit === "parallel" && start <= target) {
          setMessage("For a parallel circuit, Start value must be above Target value.", true);
          return;
        }

        const combinations = findCombinations(target, series, circuit, start);
        for (const { r1, r2, deviation: percent } of combinations) {
          const operator = circuit === "parallel" ? "||" : "+";
          addRow(circuit, target, seriesName, 2,
            `${formatValue(r1)} ${operator} ${formatValue(r2)}`,
            percent, maxDeviation);
        }
        return;
      }

      const single = nearest(target, series);
      addRow(circuit, target, seriesName, 1, formatValue(single),
        deviation(single, target), maxDeviation);

      if (amount >= 2) {
        const combinations = findCombinations(target, series, circuit);
        for (const { r1, r2, deviation: percent } of combinations) {
          const operator = circuit === "parallel" ? "||" : "+";
          addRow(circuit, target, seriesName, 2,
            `${formatValue(r1)} ${operator} ${formatValue(r2)}`,
            percent, maxDeviation);
        }
      }
    });

    $("#ohmfinder-clear").addEventListener("click", () => {
      results.replaceChildren();
      setMessage("");
    });
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initializeOhmfinder, { once: true });
  } else {
    initializeOhmfinder();
  }
})();
OHMFINDER_JS;

    echo '<script id="ohmfinder-widget-script">' . $ohmfinder_js . '</script>';
}, 100);

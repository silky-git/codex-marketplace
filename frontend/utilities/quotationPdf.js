/**
 * Quotation PDF Generator
 *
 * Captures the rendered `.qd-document` DOM element using html2canvas and
 * embeds it as a high-resolution image inside a jsPDF A4 document.
 *
 * This approach correctly handles:
 *   * Arabic (and all Unicode) text - the browser's own font engine renders it
 *   * RTL layout - captured as-is from the live DOM
 *   * Company logos and images (CORS-safe fetch)
 *   * Multi-page documents (content taller than one A4 page is split automatically)
 *
 * @param {object}  opts
 * @param {Element} opts.element  - The DOM element to capture (the .qd-document div)
 * @param {string}  opts.filename - Filename for the downloaded PDF
 *
 * @returns {Promise<void>} Triggers browser download directly.
 * @throws  {Error}         Re-throws on capture/PDF failure so the caller can show an error toast.
 */
export async function generateQuotationPdf({ element, filename }) {
    if (!element) {
        throw new Error('generateQuotationPdf: no DOM element provided');
    }

    // Dynamically import heavy dependencies - SSR-safe, only runs in the browser
    const [{ jsPDF }, html2canvasModule] = await Promise.all([
        import('jspdf'),
        import('html2canvas')
    ]);
    const html2canvas = html2canvasModule.default || html2canvasModule;

    // 1. Capture the element at 2x resolution for sharp output
    const canvas = await html2canvas(element, {
        scale: 2,
        useCORS: true,
        backgroundColor: '#ffffff',
        logging: false,
        removeContainer: true
    });

    const imgData = canvas.toDataURL('image/jpeg', 0.95);

    // 2. Calculate proportional A4 dimensions
    const PDF_W = 210;
    const PDF_H = 297;

    const imgWidthMm = PDF_W;
    const imgHeightMm = (canvas.height / canvas.width) * PDF_W;

    // 3. Build the PDF, splitting content across pages when it overflows
    const doc = new jsPDF({
        orientation: 'portrait',
        unit: 'mm',
        format: 'a4',
        compress: true
    });

    let remainingMm = imgHeightMm;
    let pageIndex = 0;

    while (remainingMm > 0) {
        if (pageIndex > 0) doc.addPage();

        doc.addImage(
            imgData,
            'JPEG',
            0,
            -(pageIndex * PDF_H),
            imgWidthMm,
            imgHeightMm
        );

        remainingMm -= PDF_H;
        pageIndex++;
    }

    doc.save(filename);
}

import csv
import argparse
from bs4 import BeautifulSoup

def clean_html(html):
    """Remove all 'style' attributes from the HTML content."""
    soup = BeautifulSoup(html, 'html.parser')
    for tag in soup.find_all(True):  # Find all tags.
        if 'style' in tag.attrs:
            del tag.attrs['style']
    return str(soup)

def preprocess_html(html):
    """
    Preprocess HTML:
    - Remove 'style' attributes.
    """
    return clean_html(html)

def process_csv(input_file, output_file, output_type):
    """Processes the input CSV based on the specified output type."""
    with open(input_file, 'r', encoding='utf-8-sig') as infile, \
         open(output_file, 'w', encoding='utf-8', newline='') as outfile:

        reader = csv.DictReader(infile)

        # Define fieldnames based on output type.
        if output_type == "text":
            fieldnames = ['news_item_id', 'index', 'composite_id', 'value']
        elif output_type == "images":
            fieldnames = ['news_item_id', 'index', 'composite_id', 'alt', 'src']
        elif output_type == "iframes":
            fieldnames = ['news_item_id', 'index', 'composite_id', 'title', 'src']
        else:
            raise ValueError("Invalid output type. Use 'text', 'images', or 'iframes'.")

        writer = csv.DictWriter(outfile, fieldnames=fieldnames)
        writer.writeheader()

        for i, row in enumerate(reader, start=1):
            news_item_id = row.get('NewsItemID') or row.get('\ufeffNewsItemID')
            page_text = row.get('PageText')

            if not news_item_id or not page_text:
                print(f"Skipping row {i}: Missing 'NewsItemID' or 'PageText'")
                continue

            # Preprocess the HTML to clean attributes.
            processed_html = preprocess_html(page_text)
            soup = BeautifulSoup(processed_html, 'html.parser')

            index = 0  # Reset the index for each CSV row.

            if output_type == "text":
                buffer = ''  # Collects text content until a delimiter is hit.
                for child in soup.contents:
                    if child.name in ["iframe", "img"]:
                        # Write buffered text content as a "text" row if present.
                        if buffer.strip():
                            writer.writerow({
                                'composite_id': f"{news_item_id}-{index}",
                                'index': index,
                                'news_item_id': news_item_id,
                                'value': buffer.strip(),
                            })
                            index += 1
                            buffer = ''  # Reset the buffer.

                        # Skip processing <img> and <iframe> for text output.
                    else:
                        buffer += str(child)

                # Write any remaining buffer content as the last "text" row.
                if buffer.strip():
                    writer.writerow({
                        'composite_id': f"{news_item_id}-{index}",
                        'index': index,
                        'news_item_id': news_item_id,
                        'value': buffer.strip(),
                    })

            elif output_type == "images":
                for img in soup.find_all("img"):
                    writer.writerow({
                        'composite_id': f"{news_item_id}-{index}",
                        'index': index,
                        'news_item_id': news_item_id,
                        'alt': img.get('alt', ''),
                        'src': img.get('src', ''),
                    })
                    index += 1

            elif output_type == "iframes":
                for iframe in soup.find_all("iframe"):
                    writer.writerow({
                        'composite_id': f"{news_item_id}-{index}",
                        'index': index,
                        'news_item_id': news_item_id,
                        'title': iframe.get('title', ''),
                        'src': iframe.get('src', ''),
                    })
                    index += 1

        print(f"Processing complete! Output saved to {output_file}")

if __name__ == '__main__':
    parser = argparse.ArgumentParser(description="Process News Content CSV.")
    parser.add_argument('input_file', help="Path to the input CSV file")
    parser.add_argument('output_type', choices=['text', 'images', 'iframes'], help="Type of output to generate")
    args = parser.parse_args()

    # Dynamically create the output file name.
    base_output_file = 'output'
    output_file = f"{base_output_file}_{args.output_type}.csv"

    # Run the CSV processor.
    process_csv(args.input_file, output_file, args.output_type)

# if __name__ == '__main__':
#     # Specify input and output file paths.
#     input_csv = 'news.csv'  # Replace with your input file.
#     output_csv = 'news_paragraphs.csv'  # Replace with your desired output file.
#
#     process_csv(input_csv, output_csv)
